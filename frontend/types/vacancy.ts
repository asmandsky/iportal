export interface Vacancy {
    id: number;
    title: string;
    description: string;
    salary: string;
}

export interface ApiResponse {
    data: Vacancy[];
    total: number;
    total_pages: number;
}
