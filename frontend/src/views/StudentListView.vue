<template>
  <div class="student-list">
    <div class="header">
      <div class="header-left">
        <h1>👥 Students</h1>
        <p class="header-subtitle">Manage and view all students</p>
      </div>
    </div>

    <div class="filters">
      <input
        v-model="searchQuery"
        type="text"
        placeholder="Search by name or student ID..."
        @input="handleSearch"
      />
      <select v-model="selectedClass" @change="loadStudents">
        <option value="">All Classes</option>
        <option value="10A">10A</option>
        <option value="10B">10B</option>
        <option value="11A">11A</option>
        <option value="11B">11B</option>
        <option value="12A">12A</option>
        <option value="12B">12B</option>
      </select>
      <select v-model="selectedSection" @change="loadStudents">
        <option value="">All Sections</option>
        <option value="A">A</option>
        <option value="B">B</option>
        <option value="C">C</option>
      </select>
    </div>

    <div v-if="loading" class="loading">Loading...</div>

    <div v-else>
      <table class="students-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Student ID</th>
            <th>Class</th>
            <th>Section</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="student in students" :key="student.id">
            <td>{{ student.id }}</td>
            <td>{{ student.name }}</td>
            <td>{{ student.student_id }}</td>
            <td>{{ student.class }}</td>
            <td>{{ student.section }}</td>
          </tr>
        </tbody>
      </table>

      <div class="pagination">
        <button
          @click="changePage(pagination.current_page - 1)"
          :disabled="pagination.current_page === 1"
        >
          Previous
        </button>
        <span>
          Page {{ pagination.current_page }} of {{ pagination.last_page }}
        </span>
        <button
          @click="changePage(pagination.current_page + 1)"
          :disabled="pagination.current_page === pagination.last_page"
        >
          Next
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useStudentsStore } from '../stores/students'

const studentsStore = useStudentsStore()

const searchQuery = ref('')
const selectedClass = ref('')
const selectedSection = ref('')
const loading = ref(false)

const students = computed(() => studentsStore.students)
const pagination = computed(() => studentsStore.pagination)

let searchTimeout

function handleSearch() {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    loadStudents()
  }, 500)
}

async function loadStudents() {
  loading.value = true
  try {
    const params = {
      page: pagination.value.current_page,
      per_page: 15,
    }

    if (searchQuery.value) {
      params.search = searchQuery.value
    }
    if (selectedClass.value) {
      params.class = selectedClass.value
    }
    if (selectedSection.value) {
      params.section = selectedSection.value
    }

    await studentsStore.fetchStudents(params)
  } catch (error) {
    console.error('Error loading students:', error)
  } finally {
    loading.value = false
  }
}

function changePage(page) {
  studentsStore.pagination.current_page = page
  loadStudents()
}

onMounted(() => {
  loadStudents()
})
</script>


<style scoped>
.student-list {
  padding: 1.5rem;
  max-width: 1400px;
  margin: 0 auto;
  min-height: calc(100vh - 80px);
  width: 100%;
  box-sizing: border-box;
}

@media (max-width: 768px) {
  .student-list {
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


.filters {
  display: flex;
  gap: 1rem;
  margin-bottom: 1.5rem;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  padding: 1.5rem;
  border-radius: 15px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
  flex-wrap: wrap;
  width: 100%;
  box-sizing: border-box;
}

@media (max-width: 768px) {
  .filters {
    flex-direction: column;
    padding: 1rem;
    gap: 0.75rem;
  }

  .filters input,
  .filters select {
    width: 100%;
  }
}

.filters input,
.filters select {
  padding: 0.75rem;
  border: 2px solid #e0e0e0;
  border-radius: 10px;
  flex: 1;
  background: white;
  font-size: 0.95rem;
  transition: all 0.3s ease;
}

.filters input:focus,
.filters select:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.students-table {
  width: 100%;
  border-collapse: collapse;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  border-radius: 15px;
  overflow-x: auto;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
  margin-bottom: 2rem;
  display: block;
}

@media (max-width: 768px) {
  .students-table {
    display: block;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
  }

  .students-table th,
  .students-table td {
    padding: 0.75rem;
    font-size: 0.9rem;
  }

  .students-table th {
    font-size: 0.75rem;
  }
}

.students-table thead,
.students-table tbody,
.students-table tr {
  display: table;
  width: 100%;
  table-layout: fixed;
}

.students-table th,
.students-table td {
  padding: 1.25rem;
  text-align: left;
  border-bottom: 1px solid #f0f0f0;
  word-wrap: break-word;
}

.students-table th {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  font-weight: 600;
  text-transform: uppercase;
  font-size: 0.85rem;
  letter-spacing: 0.5px;
}

.students-table tbody tr {
  transition: all 0.2s ease;
}

.students-table tbody tr:hover {
  background: #f8f9ff;
  transform: scale(1.01);
}

.students-table tbody tr:last-child td {
  border-bottom: none;
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 1rem;
  margin-top: 1.5rem;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  padding: 1rem;
  border-radius: 15px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
  flex-wrap: wrap;
  width: 100%;
  box-sizing: border-box;
}

@media (max-width: 768px) {
  .pagination {
    flex-direction: column;
    gap: 0.75rem;
  }

  .pagination span {
    order: -1;
  }
}

.pagination button {
  padding: 0.75rem 1.5rem;
  border: 2px solid #667eea;
  background: white;
  color: #667eea;
  border-radius: 10px;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.3s ease;
}

.pagination button:hover:not(:disabled) {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  transform: translateY(-2px);
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.pagination button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
  border-color: #ddd;
  color: #999;
}

.pagination span {
  font-weight: 600;
  color: #667eea;
}

.loading {
  text-align: center;
  padding: 4rem;
  color: white;
  font-size: 1.2rem;
  font-weight: 600;
}
</style>

