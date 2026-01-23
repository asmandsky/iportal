<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute, useNuxtApp } from 'nuxt/app'
import type { Vacancy } from '../../types/vacancy'

const route = useRoute()
const { $api } = useNuxtApp()

const vacancy = ref<Vacancy | null>(null)
const isLoading = ref(false)
const error = ref<string | null>(null)

const loadVacancy = async () => {
  isLoading.value = true
  error.value = null

  try {
    const id = String(route.params.id) // Приводим к строке
    const response = await $api.getVacancy(id)

    vacancy.value = response.data
  } catch (err) {
    error.value = 'Не удалось загрузить вакансию'
    console.error('Ошибка загрузки вакансии:', err)
  } finally {
    isLoading.value = false
  }
}

onMounted(loadVacancy)
</script>

<template>
  <div class="vacancy-page container">
    <div v-if="isLoading" class="loader">
      Загружается...
    </div>

    <div v-else-if="error" class="error">
      {{ error }}
    </div>

    <div v-else-if="vacancy" class="vacancy-details">
      <h1>{{ vacancy.title }}</h1>

      <div class="meta">
        <span>Зарплата: {{ vacancy.salary }} ₽</span>
      </div>

      <div class="description">
        <h3>Описание</h3>
        <p>{{ vacancy.description }}</p>
      </div>

      <button @click="$router.push('/vacancies')" class="back-btn">
        ← Вернуться к списку
      </button>
    </div>
  </div>
</template>

<style scoped>
.vacancy-page {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
}
.loader, .error {
  text-align: center;
  padding: 40px 0;
}
.error {
  color: #721c24;
  background-color: #f8d7da;
  border: 1px solid #f5c6cb;
  border-radius: 4px;
  padding: 15px;
}
.meta {
  display: flex;
  gap: 20px;
  color: #6c757d;
  font-size: 0.9rem;
  margin-bottom: 20px;
}
.description {
  margin-top: 30px;
}
.back-btn {
  display: inline-block;
  margin-top: 30px;
  padding: 10px 20px;
  background-color: #007bff;
  color: white;
  text-decoration: none;
  border-radius: 4px;
  cursor: pointer;
}
</style>
