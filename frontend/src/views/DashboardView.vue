<template>
  <div class="dashboard">
    <div class="header">
      <div class="header-left">
        <h1>📊 Dashboard</h1>
        <p class="header-subtitle">Welcome back! Here's today's overview</p>
      </div>
    </div>

    <div v-if="loading" class="loading">Loading...</div>

    <div v-else>
      <div class="stats-grid">
        <div class="stat-card stat-card-blue">
          <div class="stat-icon">👥</div>
          <div class="stat-content">
            <h3>Total Students</h3>
            <p class="stat-value">{{ summary?.total_students || 0 }}</p>
          </div>
        </div>
        <div class="stat-card stat-card-green">
          <div class="stat-icon">✅</div>
          <div class="stat-content">
            <h3>Present Today</h3>
            <p class="stat-value present">{{ summary?.present || 0 }}</p>
          </div>
        </div>
        <div class="stat-card stat-card-red">
          <div class="stat-icon">❌</div>
          <div class="stat-content">
            <h3>Absent Today</h3>
            <p class="stat-value absent">{{ summary?.absent || 0 }}</p>
          </div>
        </div>
        <div class="stat-card stat-card-yellow">
          <div class="stat-icon">⏰</div>
          <div class="stat-content">
            <h3>Late Today</h3>
            <p class="stat-value late">{{ summary?.late || 0 }}</p>
          </div>
        </div>
        <div class="stat-card stat-card-purple">
          <div class="stat-icon">📈</div>
          <div class="stat-content">
            <h3>Attendance %</h3>
            <p class="stat-value">{{ summary?.attendance_percentage || 0 }}%</p>
          </div>
        </div>
      </div>

      <div class="chart-section">
        <h2>Monthly Attendance Chart</h2>
        <div class="chart-controls">
          <select v-model="selectedClass" @change="loadChart">
            <option value="">All Classes</option>
            <option value="10A">10A</option>
            <option value="10B">10B</option>
            <option value="11A">11A</option>
            <option value="11B">11B</option>
            <option value="12A">12A</option>
            <option value="12B">12B</option>
          </select>
          <input v-model="selectedMonth" type="month" @change="loadChart" />
        </div>
        <div v-if="chartData" class="chart-container">
          <Line :data="chartData" :options="chartOptions" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useAttendanceStore } from '../stores/attendance'
import { Line } from 'vue-chartjs'
import { Chart as ChartJS, CategoryScale, LinearScale, PointElement, LineElement, Title, Tooltip, Legend } from 'chart.js'

ChartJS.register(CategoryScale, LinearScale, PointElement, LineElement, Title, Tooltip, Legend)

const attendanceStore = useAttendanceStore()

const loading = ref(false)
const selectedClass = ref('10A')
const selectedMonth = ref(new Date().toISOString().slice(0, 7))

const summary = computed(() => attendanceStore.todaySummary)

const chartData = ref(null)
const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      position: 'top',
      labels: {
        font: {
          size: 14,
          weight: 'bold',
        },
        color: '#667eea',
      },
    },
    title: {
      display: true,
      text: 'Monthly Attendance Trend',
      font: {
        size: 18,
        weight: 'bold',
      },
      color: '#667eea',
      padding: {
        top: 10,
        bottom: 20,
      },
    },
  },
  scales: {
    y: {
      beginAtZero: true,
      max: 100,
      ticks: {
        color: '#666',
        font: {
          weight: 'bold',
        },
      },
      grid: {
        color: 'rgba(102, 126, 234, 0.1)',
      },
    },
    x: {
      ticks: {
        color: '#666',
        font: {
          weight: 'bold',
        },
      },
      grid: {
        color: 'rgba(102, 126, 234, 0.1)',
      },
    },
  },
}

async function loadSummary() {
  loading.value = true
  try {
    await attendanceStore.fetchTodaySummary()
  } catch (error) {
    console.error('Error loading summary:', error)
  } finally {
    loading.value = false
  }
}

async function loadChart() {
  if (!selectedClass.value || !selectedMonth.value) return

  try {
    const report = await attendanceStore.fetchMonthlyReport(selectedMonth.value, selectedClass.value)
    
    // Generate chart data from report
    const days = Array.from({ length: report.total_days }, (_, i) => i + 1)
    const presentData = days.map(day => {
      const date = `${selectedMonth.value}-${String(day).padStart(2, '0')}`
      return report.students.reduce((sum, student) => {
        // This is simplified - in real app, you'd aggregate by date
        return sum + (student.present || 0)
      }, 0) / report.students.length
    })

    chartData.value = {
      labels: days.map(d => `Day ${d}`),
      datasets: [
        {
          label: 'Average Attendance %',
          data: presentData,
          borderColor: 'rgb(102, 126, 234)',
          backgroundColor: 'rgba(102, 126, 234, 0.2)',
          borderWidth: 3,
          fill: true,
          tension: 0.4,
          pointBackgroundColor: 'rgb(102, 126, 234)',
          pointBorderColor: '#fff',
          pointBorderWidth: 2,
          pointRadius: 5,
          pointHoverRadius: 7,
        },
      ],
    }
  } catch (error) {
    console.error('Error loading chart:', error)
  }
}


onMounted(() => {
  loadSummary()
  loadChart()
})
</script>

<style scoped>
.dashboard {
  padding: 1.5rem;
  max-width: 1400px;
  margin: 0 auto;
  min-height: calc(100vh - 80px);
  width: 100%;
  box-sizing: border-box;
}

@media (max-width: 768px) {
  .dashboard {
    padding: 1rem;
  }
}

.header {
  display: flex;
  justify-content: flex-start;
  align-items: center;
  margin-bottom: 2rem;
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
    margin-bottom: 1.5rem;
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


.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
  width: 100%;
}

@media (max-width: 768px) {
  .stats-grid {
    grid-template-columns: 1fr;
    gap: 1rem;
    margin-bottom: 1.5rem;
  }
}

@media (min-width: 769px) and (max-width: 1024px) {
  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

.stat-card {
  background: white;
  padding: 1.5rem;
  border-radius: 15px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
  display: flex;
  align-items: center;
  gap: 1rem;
  transition: all 0.3s ease;
  border-left: 5px solid;
  position: relative;
  overflow: hidden;
}

.stat-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 4px;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.5), transparent);
  animation: shimmer 2s infinite;
}

@keyframes shimmer {
  0% { transform: translateX(-100%); }
  100% { transform: translateX(100%); }
}

.stat-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
}

.stat-card-blue {
  border-left-color: #4facfe;
  background: linear-gradient(135deg, #ffffff 0%, #e3f2fd 100%);
}

.stat-card-green {
  border-left-color: #00e676;
  background: linear-gradient(135deg, #ffffff 0%, #e8f5e9 100%);
}

.stat-card-red {
  border-left-color: #ff5252;
  background: linear-gradient(135deg, #ffffff 0%, #ffebee 100%);
}

.stat-card-yellow {
  border-left-color: #ffc107;
  background: linear-gradient(135deg, #ffffff 0%, #fffde7 100%);
}

.stat-card-purple {
  border-left-color: #9c27b0;
  background: linear-gradient(135deg, #ffffff 0%, #f3e5f5 100%);
}

.stat-icon {
  font-size: 2.5rem;
  width: 60px;
  height: 60px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(255, 255, 255, 0.8);
  border-radius: 12px;
  flex-shrink: 0;
}

.stat-content {
  flex: 1;
}

.stat-card h3 {
  margin: 0 0 0.5rem 0;
  color: #666;
  font-size: 0.85rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.stat-value {
  font-size: 2.2rem;
  font-weight: 700;
  margin: 0;
  color: #333;
}

.stat-value.present {
  color: #00e676;
}

.stat-value.absent {
  color: #ff5252;
}

.stat-value.late {
  color: #ffc107;
}

.chart-section {
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  padding: 2rem;
  border-radius: 15px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
  width: 100%;
  box-sizing: border-box;
}

@media (max-width: 768px) {
  .chart-section {
    padding: 1.5rem;
  }

  .chart-section h2 {
    font-size: 1.25rem;
  }
}

.chart-section h2 {
  color: #667eea;
  margin-bottom: 1.5rem;
  font-size: 1.5rem;
}

.chart-controls {
  display: flex;
  gap: 1rem;
  margin-bottom: 1.5rem;
  flex-wrap: wrap;
}

@media (max-width: 768px) {
  .chart-controls {
    flex-direction: column;
  }

  .chart-controls select,
  .chart-controls input {
    width: 100%;
  }
}

.chart-controls select,
.chart-controls input {
  padding: 0.75rem;
  border: 2px solid #e0e0e0;
  border-radius: 10px;
  background: white;
  font-size: 0.95rem;
  transition: all 0.3s ease;
}

.chart-controls select:focus,
.chart-controls input:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.chart-container {
  height: 400px;
  position: relative;
  width: 100%;
}

@media (max-width: 768px) {
  .chart-container {
    height: 300px;
  }
}

.loading {
  text-align: center;
  padding: 4rem;
  color: white;
  font-size: 1.2rem;
  font-weight: 600;
}
</style>

