<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { NButton, NDataTable, NPagination, NCard, NSpin, NSelect } from 'naive-ui'
import type { DataTableColumns, SelectOption } from 'naive-ui'
import { fetchMonthlyReport, fetchAvailableYears } from './api'
import type { CarReport } from './types'

const yearOptions = ref<SelectOption[]>([])
const monthOptions: SelectOption[] = Array.from({ length: 12 }, (_, i) => ({
  label: String(i + 1),
  value: i + 1,
}))

const selectedYear = ref<number | null>(null)
const selectedMonth = ref<number>(1)

const loading = ref(false)
const cars = ref<CarReport[]>([])
const totalItems = ref(0)
const currentPage = ref(1)
const pageSize = ref(20)
const reportLoaded = ref(false)
const selectedReportYear = ref(new Date().getFullYear())
const selectedReportMonth = ref(1)

const columns = computed<DataTableColumns<CarReport>>(() => {
  return [
    {
      title: 'Car',
      key: 'car',
      children: [
        { title: 'id', key: 'id', width: 70 },
        { title: 'name', key: 'name', minWidth: 150 },
        { title: 'year', key: 'year', width: 80 },
        { title: 'color', key: 'color', width: 100 },
        { title: 'number', key: 'number', width: 120 },
      ],
    },
    {
      title: `${selectedReportMonth.value}.${selectedReportYear.value}`,
      key: 'calendar',
      children: [
        { title: 'free', key: 'free', width: 70 },
        { title: 'busy', key: 'busy', width: 70 },
        { title: 'all', key: 'all', width: 70 },
      ],
    },
  ]
})

onMounted(async () => {
  try {
    const res = await fetchAvailableYears()
    yearOptions.value = res.years.map((y) => ({ label: String(y), value: y }))
    if (res.years.length > 0) {
      selectedYear.value = res.years[0]
    }
  } catch (e) {
    console.error('Failed to load available years:', e)
  }
})

async function loadReport(page = 1) {
  if (!selectedYear.value) return
  loading.value = true
  try {
    const res = await fetchMonthlyReport(
      selectedYear.value,
      selectedMonth.value,
      page,
      pageSize.value,
    )
    cars.value = res.data
    totalItems.value = res.meta.total_items
    currentPage.value = res.meta.current_page
    selectedReportYear.value = res.year
    selectedReportMonth.value = res.month
    reportLoaded.value = true
  } catch (e) {
    console.error('Failed to load report:', e)
  } finally {
    loading.value = false
  }
}

function onShowData() {
  currentPage.value = 1
  loadReport(1)
}

function onPageChange(page: number) {
  loadReport(page)
}

function onPageSizeChange(size: number) {
  pageSize.value = size
  currentPage.value = 1
  loadReport(1)
}
</script>

<template>
  <div class="container">
    <NCard title="Filters" size="small" class="filters-card">
      <div class="filters">
        <div class="filter-group">
          <label>Years</label>
          <NSelect
            v-model:value="selectedYear"
            :options="yearOptions"
            placeholder="Select year"
            class="filter-select"
          />
        </div>
        <div class="filter-group">
          <label>Months</label>
          <NSelect
            v-model:value="selectedMonth"
            :options="monthOptions"
            placeholder="Select month"
            class="filter-select"
          />
        </div>
      </div>
      <NButton type="primary" @click="onShowData" :loading="loading" class="show-btn">
        Show data
      </NButton>
    </NCard>

    <template v-if="reportLoaded">
      <h2>Results</h2>
      <p>All cars: {{ totalItems }}</p>

      <NSpin :show="loading">
        <NDataTable
          :columns="columns"
          :data="cars"
          :bordered="true"
          :single-line="false"
          :row-key="(row: CarReport) => row.id"
          size="small"
        />
      </NSpin>

      <div class="pagination">
        <NPagination
          :page="currentPage"
          :page-size="pageSize"
          :item-count="totalItems"
          :page-sizes="[10, 20, 50, 100]"
          show-size-picker
          @update:page="onPageChange"
          @update:page-size="onPageSizeChange"
        />
      </div>
    </template>
  </div>
</template>

<style scoped>
.container {
  max-width: 1400px;
  margin: 0 auto;
  padding: 24px 32px;
}

.filters-card {
  margin-bottom: 24px;
}

.filters {
  display: flex;
  gap: 24px;
}

.filter-group {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.filter-group label {
  font-weight: 600;
}

.filter-select {
  min-width: 200px;
}

.show-btn {
  margin-top: 12px;
}

.pagination {
  display: flex;
  justify-content: flex-end;
  margin-top: 16px;
}
</style>
