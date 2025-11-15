import { ref } from 'vue'
import { defineStore } from 'pinia'
import { studentsApi } from '../api/students'

export const useStudentsStore = defineStore('students', () => {
  const students = ref([])
  const currentStudent = ref(null)
  const pagination = ref({
    current_page: 1,
    last_page: 1,
    per_page: 15,
    total: 0,
  })
  const loading = ref(false)

  async function fetchStudents(params = {}) {
    loading.value = true
    try {
      const response = await studentsApi.list(params)
      students.value = response.data.data
      pagination.value = response.data.meta
      return response.data
    } catch (error) {
      console.error('Error fetching students:', error)
      throw error
    } finally {
      loading.value = false
    }
  }

  async function fetchStudent(id) {
    loading.value = true
    try {
      const response = await studentsApi.get(id)
      currentStudent.value = response.data.data
      return response.data.data
    } catch (error) {
      console.error('Error fetching student:', error)
      throw error
    } finally {
      loading.value = false
    }
  }

  async function createStudent(data) {
    try {
      const response = await studentsApi.create(data)
      return response.data
    } catch (error) {
      console.error('Error creating student:', error)
      throw error
    }
  }

  async function updateStudent(id, data) {
    try {
      const response = await studentsApi.update(id, data)
      return response.data
    } catch (error) {
      console.error('Error updating student:', error)
      throw error
    }
  }

  async function deleteStudent(id) {
    try {
      await studentsApi.delete(id)
      students.value = students.value.filter(s => s.id !== id)
    } catch (error) {
      console.error('Error deleting student:', error)
      throw error
    }
  }

  return {
    students,
    currentStudent,
    pagination,
    loading,
    fetchStudents,
    fetchStudent,
    createStudent,
    updateStudent,
    deleteStudent,
  }
})

