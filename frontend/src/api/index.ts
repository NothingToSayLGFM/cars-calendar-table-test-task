import axios from 'axios'
import type { MonthlyReportResponse, YearsResponse } from '../types'

const api = axios.create({
  baseURL: '/api',
})

export async function fetchMonthlyReport(
  year: number,
  month: number,
  page: number = 1,
  limit: number = 20,
): Promise<MonthlyReportResponse> {
  const { data } = await api.get<MonthlyReportResponse>('/report/monthly', {
    params: { year, month, page, limit },
  })
  return data
}

export async function fetchAvailableYears(): Promise<YearsResponse> {
  const { data } = await api.get<YearsResponse>('/report/years')
  return data
}
