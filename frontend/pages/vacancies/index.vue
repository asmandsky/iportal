<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useNuxtApp } from 'nuxt/app'
import type { ApiResponse } from '../../types/vacancy'

const { $api } = useNuxtApp()

const vacancies = ref<ApiResponse['data']>([])
const totalPages = ref(1)
const currentPage = ref(1)

const loadVacancies = async (page: number) => {
  try {
    const result = await $api.getVacancies(page)
    vacancies.value = result.data
    totalPages.value = result.total_pages || 1
    currentPage.value = page
    console.log(`Вакансии (страница ${page}):`, result)
  } catch (err) {
    console.error('Ошибка загрузки вакансий:', err)
  }
}

const goToPage = (newPage: number) => {
  if (newPage < 1 || newPage > totalPages.value) return // Защита от выхода за границы
  loadVacancies(newPage)
}

const prevPage = () => goToPage(currentPage.value - 1)
const nextPage = () => goToPage(currentPage.value + 1)

onMounted(() => loadVacancies(1))
</script>

<template>
  <div class="container">
    <h1>Вакансии</h1>

    <table class="table">
      <thead>
      <tr>
        <th>Название</th>
        <th>Описание</th>
        <th>Зарплата</th>
      </tr>
      </thead>
      <tbody>
      <tr v-for="v in vacancies" :key="v.id">
        <td>{{ v.title }}</td>
        <td>{{ v.description }}</td>
        <td>{{ v.salary }} ₽</td>
      </tr>
      </tbody>
    </table>

    <div class="pagination">
      <button
          :disabled="currentPage === 1"
          @click="prevPage"
      >
        ← Предыдущая
      </button>
      <span>Страница {{ currentPage }} из {{ totalPages }}</span>
      <button
          :disabled="currentPage >= totalPages"
          @click="nextPage"
      >
        Следующая →
      </button>
    </div>
  </div>
</template>

<style scoped>
.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}
.table {
  width: 100%;
  border-collapse: collapse;
}
.table th, .table td {
  border: 1px solid #ddd;
  padding: 8px;
  text-align: left;
}
.pagination {
  margin-top: 20px;
  display: flex;
  justify-content: center;
  gap: 10px;
  align-items: center;
}
button {
  padding: 8px 12px;
  border: none;
  background-color: #007bff;
  color: white;
  cursor: pointer;
  border-radius: 4px;
}
button:disabled {
  background-color: #ccc;
  cursor: not-allowed;
}
</style>
