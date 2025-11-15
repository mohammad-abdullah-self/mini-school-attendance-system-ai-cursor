<template>
  <div class="attendance-recording">
    <div class="header">
      <div class="header-left">
        <h1>📝 Record Attendance</h1>
        <p class="header-subtitle">Mark student attendance for today</p>
      </div>
    </div>

    <div class="controls">
      <div class="control-group">
        <label>Class</label>
        <select v-model="selectedClass" @change="loadStudents">
          <option value="">Select Class</option>
          <option value="10A">10A</option>
          <option value="10B">10B</option>
          <option value="11A">11A</option>
          <option value="11B">11B</option>
          <option value="12A">12A</option>
          <option value="12B">12B</option>
        </select>
      </div>
      <div class="control-group">
        <label>Section</label>
        <select v-model="selectedSection" @change="loadStudents">
          <option value="">All Sections</option>
          <option value="A">A</option>
          <option value="B">B</option>
          <option value="C">C</option>
        </select>
      </div>
      <div class="control-group">
        <label>Date</label>
        <input v-model="selectedDate" type="date" @change="loadStudents" />
      </div>
      <div class="bulk-actions">
        <button @click="markAll('present')" class="btn-present">Mark All Present</button>
        <button @click="markAll('absent')" class="btn-absent">Mark All Absent</button>
        <button @click="markAll('late')" class="btn-late">Mark All Late</button>
      </div>
    </div>

    <div v-if="loading" class="loading">Loading...</div>

    <div v-else-if="studentsForAttendance.length > 0">
      <div class="stats-bar">
        <div class="stat stat-total">
          <span class="stat-label">Total</span>
          <span class="stat-number">{{ studentsForAttendance.length }}</span>
        </div>
        <div class="stat stat-present">
          <span class="stat-label">Present</span>
          <span class="stat-number">{{ attendanceCounts.present }}</span>
        </div>
        <div class="stat stat-absent">
          <span class="stat-label">Absent</span>
          <span class="stat-number">{{ attendanceCounts.absent }}</span>
        </div>
        <div class="stat stat-late">
          <span class="stat-label">Late</span>
          <span class="stat-number">{{ attendanceCounts.late }}</span>
        </div>
        <div class="stat stat-percentage">
          <span class="stat-label">Attendance</span>
          <span class="stat-number">{{ attendancePercentage }}%</span>
        </div>
      </div>

      <table class="attendance-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Student ID</th>
            <th>Status</th>
            <th>Note</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="student in studentsForAttendance" :key="student.id">
            <td>{{ student.name }}</td>
            <td>{{ student.student_id }}</td>
            <td>
              <select v-model="attendanceData[student.id].status">
                <option value="present">Present</option>
                <option value="absent">Absent</option>
                <option value="late">Late</option>
              </select>
            </td>
            <td>
              <input
                v-model="attendanceData[student.id].note"
                type="text"
                placeholder="Optional note"
              />
            </td>
          </tr>
        </tbody>
      </table>

      <div class="submit-section">
        <button @click="submitAttendance" class="btn-submit" :disabled="!canSubmit">
          Save Attendance
        </button>
        <div v-if="submitMessage" :class="['message', submitMessageType]">
          {{ submitMessage }}
        </div>
      </div>
    </div>

    <div v-else class="empty-state">
      <p>Select a class to load students</p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue'
import { useAttendanceStore } from '../stores/attendance'

const attendanceStore = useAttendanceStore()

const selectedClass = ref('')
const selectedSection = ref('')
const selectedDate = ref(new Date().toISOString().split('T')[0])
const loading = ref(false)
const submitMessage = ref('')
const submitMessageType = ref('')

const studentsForAttendance = computed(() => attendanceStore.studentsForAttendance)
const attendanceData = ref({})

const attendanceCounts = computed(() => {
  const counts = { present: 0, absent: 0, late: 0 }
  Object.values(attendanceData.value).forEach((data) => {
    if (data.status) {
      counts[data.status]++
    }
  })
  return counts
})

const attendancePercentage = computed(() => {
  const total = studentsForAttendance.value.length
  if (total === 0) return 0
  const present = attendanceCounts.value.present + attendanceCounts.value.late
  return Math.round((present / total) * 100)
})

const canSubmit = computed(() => {
  return selectedClass.value && studentsForAttendance.value.length > 0
})

watch(studentsForAttendance, (newStudents) => {
  const newData = {}
  newStudents.forEach((student) => {
    newData[student.id] = {
      student_id: student.id,
      date: selectedDate.value,
      status: student.attendance?.status || 'absent',
      note: student.attendance?.note || '',
    }
  })
  attendanceData.value = newData
}, { immediate: true })

async function loadStudents() {
  if (!selectedClass.value) {
    attendanceStore.studentsForAttendance = []
    return
  }

  loading.value = true
  try {
    const params = {
      class: selectedClass.value,
      date: selectedDate.value,
    }
    if (selectedSection.value) {
      params.section = selectedSection.value
    }
    await attendanceStore.fetchStudentsForAttendance(params)
  } catch (error) {
    console.error('Error loading students:', error)
  } finally {
    loading.value = false
  }
}

function markAll(status) {
  Object.keys(attendanceData.value).forEach((studentId) => {
    attendanceData.value[studentId].status = status
  })
}

async function submitAttendance() {
  if (!canSubmit.value) return

  loading.value = true
  submitMessage.value = ''

  try {
    const attendanceRecords = Object.values(attendanceData.value).map((data) => ({
      student_id: data.student_id,
      date: data.date,
      status: data.status,
      note: data.note || null,
    }))

    await attendanceStore.recordBulkAttendance({
      attendance: attendanceRecords,
    })

    submitMessage.value = 'Attendance recorded successfully!'
    submitMessageType.value = 'success'
    
    // Reload students to get updated attendance
    setTimeout(() => {
      loadStudents()
      submitMessage.value = ''
    }, 2000)
  } catch (error) {
    submitMessage.value = error.response?.data?.message || 'Error recording attendance'
    submitMessageType.value = 'error'
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  // Initialize with today's date
  selectedDate.value = new Date().toISOString().split('T')[0]
})
</script>

<style scoped>
.attendance-recording {
  padding: 1.5rem;
  max-width: 1400px;
  margin: 0 auto;
  min-height: calc(100vh - 80px);
  width: 100%;
  box-sizing: border-box;
}

@media (max-width: 768px) {
  .attendance-recording {
    padding: 1rem;
  }
}

.header {
  display: flex;
  justify-content: flex-start;
  align-items: center;
  margin-bottom: 1.5rem;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  padding: 1.5rem 2rem;
  border-radius: 15px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
  width: 100%;
  box-sizing: border-box;
}

@media (max-width: 768px) {
  .header {
    padding: 1rem 1.5rem;
    margin-bottom: 1rem;
  }

  .header-left h1 {
    font-size: 1.5rem;
  }

  .header-subtitle {
    font-size: 0.85rem;
  }
}

.header-left h1 {
  margin: 0;
  color: #667eea;
  font-size: 2rem;
  font-weight: 700;
}

.header-subtitle {
  margin: 0.5rem 0 0 0;
  color: #666;
  font-size: 0.9rem;
}


.controls {
  display: flex;
  gap: 1rem;
  margin-bottom: 1.5rem;
  flex-wrap: wrap;
  align-items: flex-end;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  padding: 1.5rem;
  border-radius: 15px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
  width: 100%;
  box-sizing: border-box;
}

@media (max-width: 768px) {
  .controls {
    flex-direction: column;
    align-items: stretch;
    padding: 1rem;
    gap: 0.75rem;
  }

  .control-group {
    width: 100%;
  }

  .bulk-actions {
    margin-left: 0;
    width: 100%;
    flex-direction: column;
  }

  .bulk-actions button {
    width: 100%;
  }
}

.control-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.control-group label {
  font-weight: 600;
  color: #555;
  font-size: 0.9rem;
}

.control-group select,
.control-group input {
  padding: 0.75rem;
  border: 2px solid #e0e0e0;
  border-radius: 10px;
  background: white;
  font-size: 0.95rem;
  transition: all 0.3s ease;
}

.control-group select:focus,
.control-group input:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.bulk-actions {
  display: flex;
  gap: 0.5rem;
  margin-left: auto;
  flex-wrap: wrap;
}

.bulk-actions button {
  padding: 0.75rem 1.25rem;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  color: white;
  font-weight: 600;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.bulk-actions button:hover {
  transform: translateY(-2px);
}

.btn-present {
  background: linear-gradient(135deg, #00e676 0%, #00c853 100%);
}

.btn-present:hover {
  box-shadow: 0 6px 20px rgba(0, 230, 118, 0.4);
}

.btn-absent {
  background: linear-gradient(135deg, #ff5252 0%, #f44336 100%);
}

.btn-absent:hover {
  box-shadow: 0 6px 20px rgba(255, 82, 82, 0.4);
}

.btn-late {
  background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
  color: #333;
}

.btn-late:hover {
  box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4);
}

.stats-bar {
  display: flex;
  gap: 1rem;
  padding: 1.5rem;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  margin-bottom: 1.5rem;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
  flex-wrap: wrap;
  width: 100%;
  box-sizing: border-box;
}

@media (max-width: 768px) {
  .stats-bar {
    padding: 1rem;
    gap: 0.75rem;
  }

  .stat {
    min-width: calc(50% - 0.375rem);
    padding: 0.75rem;
  }

  .stat-number {
    font-size: 1.5rem;
  }
}

.stat {
  flex: 1;
  min-width: 120px;
  padding: 1rem;
  border-radius: 12px;
  text-align: center;
  transition: all 0.3s ease;
}

.stat:hover {
  transform: translateY(-3px);
}

.stat-total {
  background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
  border: 2px solid #4facfe;
}

.stat-present {
  background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
  border: 2px solid #00e676;
}

.stat-absent {
  background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
  border: 2px solid #ff5252;
}

.stat-late {
  background: linear-gradient(135deg, #fffde7 0%, #fff9c4 100%);
  border: 2px solid #ffc107;
}

.stat-percentage {
  background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%);
  border: 2px solid #9c27b0;
}

.stat-label {
  display: block;
  font-size: 0.85rem;
  font-weight: 600;
  color: #666;
  margin-bottom: 0.5rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.stat-number {
  display: block;
  font-size: 1.8rem;
  font-weight: 700;
  color: #333;
}

.attendance-table {
  width: 100%;
  border-collapse: collapse;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  overflow-x: auto;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
  margin-bottom: 1.5rem;
  display: block;
}

@media (max-width: 768px) {
  .attendance-table {
    display: block;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }

  .attendance-table th,
  .attendance-table td {
    padding: 0.75rem;
    font-size: 0.9rem;
    min-width: 100px;
  }

  .attendance-table th {
    font-size: 0.75rem;
  }
}

.attendance-table thead,
.attendance-table tbody,
.attendance-table tr {
  display: table;
  width: 100%;
  table-layout: fixed;
}

.attendance-table th,
.attendance-table td {
  padding: 1.25rem;
  text-align: left;
  border-bottom: 1px solid #f0f0f0;
  word-wrap: break-word;
}

.attendance-table th {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  font-weight: 600;
  text-transform: uppercase;
  font-size: 0.85rem;
  letter-spacing: 0.5px;
}

.attendance-table tbody tr {
  transition: all 0.2s ease;
}

.attendance-table tbody tr:hover {
  background: #f8f9ff;
}

.attendance-table select,
.attendance-table input {
  padding: 0.75rem;
  border: 2px solid #e0e0e0;
  border-radius: 8px;
  width: 100%;
  background: white;
  transition: all 0.3s ease;
}

.attendance-table select:focus,
.attendance-table input:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.submit-section {
  text-align: center;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  padding: 2rem;
  border-radius: 15px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
  width: 100%;
  box-sizing: border-box;
}

@media (max-width: 768px) {
  .submit-section {
    padding: 1.5rem;
  }

  .btn-submit {
    width: 100%;
    padding: 1rem;
  }
}

.btn-submit {
  padding: 1rem 3rem;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  border-radius: 12px;
  font-size: 1.2rem;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

.btn-submit:hover:not(:disabled) {
  transform: translateY(-3px);
  box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
}

.btn-submit:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.message {
  margin-top: 1rem;
  padding: 1rem;
  border-radius: 10px;
  font-weight: 600;
}

.message.success {
  background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
  color: #155724;
  border-left: 4px solid #28a745;
}

.message.error {
  background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
  color: #721c24;
  border-left: 4px solid #dc3545;
}

.empty-state {
  text-align: center;
  padding: 4rem;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  color: #666;
  font-size: 1.1rem;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

.loading {
  text-align: center;
  padding: 4rem;
  color: white;
  font-size: 1.2rem;
  font-weight: 600;
}
</style>

