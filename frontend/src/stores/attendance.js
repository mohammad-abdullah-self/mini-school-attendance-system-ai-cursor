import { ref } from 'vue'
import { defineStore } from 'pinia'
import { attendanceApi } from '../api/attendance'

export const useAttendanceStore = defineStore('attendance', () => {
  const todaySummary = ref(null)
  const studentsForAttendance = ref([])
  const monthlyReport = ref(null)
  const statistics = ref(null)
  const loading = ref(false)

  async function fetchTodaySummary() {
    loading.value = true
    try {
      const response = await attendanceApi.todaySummary()
      todaySummary.value = response.data.data
      return response.data.data
    } catch (error) {
      console.error('Error fetching today summary:', error)
      throw error
    } finally {
      loading.value = false
    }
  }

  async function fetchStudentsForAttendance(params) {
    loading.value = true
    try {
      const response = await attendanceApi.getStudentsForAttendance(params)
      studentsForAttendance.value = response.data.data
      return response.data
    } catch (error) {
      console.error('Error fetching students for attendance:', error)
      throw error
    } finally {
      loading.value = false
    }
  }

  async function recordBulkAttendance(data) {
    loading.value = true
    try {
      const response = await attendanceApi.bulkRecord(data)
      return response.data
    } catch (error) {
      console.error('Error recording attendance:', error)
      throw error
    } finally {
      loading.value = false
    }
  }

  async function fetchMonthlyReport(month, class_) {
    loading.value = true
    try {
      const response = await attendanceApi.monthlyReport(month, class_)
      monthlyReport.value = response.data.data
      return response.data.data
    } catch (error) {
      console.error('Error fetching monthly report:', error)
      throw error
    } finally {
      loading.value = false
    }
  }

  async function fetchStatistics(params) {
    loading.value = true
    try {
      const response = await attendanceApi.statistics(params)
      statistics.value = response.data.data
      return response.data.data
    } catch (error) {
      console.error('Error fetching statistics:', error)
      throw error
    } finally {
      loading.value = false
    }
  }

  return {
    todaySummary,
    studentsForAttendance,
    monthlyReport,
    statistics,
    loading,
    fetchTodaySummary,
    fetchStudentsForAttendance,
    recordBulkAttendance,
    fetchMonthlyReport,
    fetchStatistics,
  }
})

