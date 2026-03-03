export interface CarReport {
  id: number
  name: string
  year: string
  number: string
  color: string
  free: number
  busy: number
  all: number
}

export interface ReportMeta {
  total_items: number
  total_pages: number
  current_page: number
  limit: number
}

export interface MonthlyReportResponse {
  year: number
  month: number
  total_days: number
  data: CarReport[]
  meta: ReportMeta
}

export interface YearsResponse {
  years: number[]
}
