<template>
  <nav class="navbar">
    <div class="navbar-container">
      <div class="navbar-brand">
        <span class="brand-icon">📚</span>
        <span class="brand-text">Attendance System</span>
      </div>
      
      <button class="mobile-menu-toggle" @click="toggleMobileMenu" v-if="isMobile">
        <span v-if="!mobileMenuOpen">☰</span>
        <span v-else>✕</span>
      </button>
      
      <div class="navbar-menu" :class="{ 'mobile-open': mobileMenuOpen }">
        <router-link to="/" class="nav-link" active-class="active" @click="closeMobileMenu">
          <span class="nav-icon">📊</span>
          <span class="nav-text">Dashboard</span>
        </router-link>
        <router-link to="/students" class="nav-link" active-class="active" @click="closeMobileMenu">
          <span class="nav-icon">👥</span>
          <span class="nav-text">Students</span>
        </router-link>
        <router-link to="/attendance" class="nav-link" active-class="active" @click="closeMobileMenu">
          <span class="nav-icon">📝</span>
          <span class="nav-text">Record Attendance</span>
        </router-link>
      </div>

      <div class="navbar-actions" :class="{ 'mobile-open': mobileMenuOpen }">
        <div class="user-info">
          <span class="user-icon">👤</span>
          <span class="user-name">{{ user?.name || 'User' }}</span>
        </div>
        <button @click="handleLogout" class="logout-btn">
          <span class="logout-icon">🚪</span>
          <span class="logout-text">Logout</span>
        </button>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { computed, ref, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const authStore = useAuthStore()

const user = computed(() => authStore.user)
const mobileMenuOpen = ref(false)
const isMobile = ref(false)

function checkMobile() {
  isMobile.value = window.innerWidth < 1024
}

function toggleMobileMenu() {
  mobileMenuOpen.value = !mobileMenuOpen.value
}

function closeMobileMenu() {
  mobileMenuOpen.value = false
}

function handleLogout() {
  authStore.logout()
  router.push('/login')
  closeMobileMenu()
}

onMounted(() => {
  checkMobile()
  window.addEventListener('resize', checkMobile)
})

onUnmounted(() => {
  window.removeEventListener('resize', checkMobile)
})
</script>

<style scoped>
.navbar {
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
  position: sticky;
  top: 0;
  z-index: 1000;
  border-bottom: 2px solid rgba(102, 126, 234, 0.2);
  width: 100%;
}

.navbar-container {
  max-width: 1400px;
  margin: 0 auto;
  padding: 1rem 2rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1.5rem;
  position: relative;
}

.navbar-brand {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  font-size: 1.25rem;
  font-weight: 700;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  flex-shrink: 0;
  z-index: 10;
}

.brand-icon {
  font-size: 1.75rem;
  animation: bounce 2s infinite;
}

@keyframes bounce {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-5px); }
}

.brand-text {
  white-space: nowrap;
}

.mobile-menu-toggle {
  display: none;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  border-radius: 8px;
  padding: 0.5rem 1rem;
  font-size: 1.5rem;
  cursor: pointer;
  z-index: 10;
  transition: all 0.3s ease;
}

.mobile-menu-toggle:hover {
  transform: scale(1.05);
}

.navbar-menu {
  display: flex;
  gap: 0.5rem;
  flex: 1;
  justify-content: center;
  align-items: center;
}

.nav-link {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 1.25rem;
  border-radius: 10px;
  text-decoration: none;
  color: #666;
  font-weight: 600;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
  white-space: nowrap;
}

.nav-link::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.1), transparent);
  transition: left 0.5s ease;
}

.nav-link:hover::before {
  left: 100%;
}

.nav-link:hover {
  background: rgba(102, 126, 234, 0.1);
  color: #667eea;
  transform: translateY(-2px);
}

.nav-link.active {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.nav-link.active .nav-icon {
  transform: scale(1.2);
}

.nav-icon {
  font-size: 1.2rem;
  transition: transform 0.3s ease;
  flex-shrink: 0;
}

.nav-text {
  white-space: nowrap;
}

.navbar-actions {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  flex-shrink: 0;
}

.user-info {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 1rem;
  background: rgba(102, 126, 234, 0.1);
  border-radius: 10px;
  color: #667eea;
  font-weight: 600;
}

.user-icon {
  font-size: 1.2rem;
  flex-shrink: 0;
}

.user-name {
  white-space: nowrap;
  max-width: 150px;
  overflow: hidden;
  text-overflow: ellipsis;
}

.logout-btn {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 1.25rem;
  background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
  color: white;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(238, 90, 111, 0.4);
  white-space: nowrap;
}

.logout-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(238, 90, 111, 0.6);
}

.logout-icon {
  font-size: 1.1rem;
  flex-shrink: 0;
}

.logout-text {
  white-space: nowrap;
}

/* Tablet Responsive */
@media (max-width: 1024px) {
  .navbar-container {
    padding: 1rem 1.5rem;
    gap: 1rem;
  }

  .brand-text {
    font-size: 1.1rem;
  }

  .nav-link {
    padding: 0.65rem 1rem;
    font-size: 0.9rem;
  }

  .user-name {
    max-width: 100px;
  }
}

/* Mobile Responsive */
@media (max-width: 768px) {
  .navbar-container {
    padding: 1rem;
    flex-wrap: nowrap;
  }

  .mobile-menu-toggle {
    display: block;
    margin-left: auto;
  }

  .navbar-brand {
    font-size: 1.1rem;
  }

  .brand-text {
    display: none;
  }

  .navbar-menu {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(10px);
    flex-direction: column;
    padding: 1rem;
    gap: 0.5rem;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    border-top: 2px solid rgba(102, 126, 234, 0.2);
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    transition: all 0.3s ease;
    z-index: 999;
  }

  .navbar-menu.mobile-open {
    max-height: 400px;
    opacity: 1;
  }

  .nav-link {
    width: 100%;
    justify-content: flex-start;
    padding: 1rem;
  }

  .navbar-actions {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(10px);
    flex-direction: column;
    padding: 1rem;
    gap: 0.75rem;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    border-top: 2px solid rgba(102, 126, 234, 0.2);
    max-height: 0;
    overflow: hidden;
    opacity: 0;
    transition: all 0.3s ease;
    z-index: 998;
  }

  .navbar-actions.mobile-open {
    max-height: 200px;
    opacity: 1;
    margin-top: 0;
  }
  
  .navbar-menu.mobile-open ~ .navbar-actions.mobile-open {
    top: calc(100% + 250px);
  }

  .user-info {
    width: 100%;
    justify-content: center;
  }

  .user-name {
    max-width: none;
  }

  .logout-btn {
    width: 100%;
    justify-content: center;
  }
}

/* Small Mobile */
@media (max-width: 480px) {
  .navbar-container {
    padding: 0.75rem;
  }

  .brand-icon {
    font-size: 1.5rem;
  }

  .nav-text {
    font-size: 0.9rem;
  }
}
</style>

