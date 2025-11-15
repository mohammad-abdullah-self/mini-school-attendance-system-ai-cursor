import api from './axios'

export const attendanceApi = {
  bulkRecord: (data) => api.post('/attendance/bulk', data),
  monthlyReport: (month, class_) => api.get(`/attendance/report/${month}/${class_}`),
  statistics: (params) => api.get('/attendance/statistics', { params }),
  todaySummary: () => api.get('/attendance/today-summary'),
  getStudentsForAttendance: (params) => api.get('/attendance/students', { params }),
  studentHistory: (studentId, params) => api.get(`/attendance/student/${studentId}`, { params }),
}

