export interface TableColumn {
    key: string;
    label: string;
    sortable?: boolean;
    render?: (value: any, row: any) => any;
    class?: string;
}

export interface TableAction {
    label: string;
    icon?: any;
    variant?: 'default' | 'destructive' | 'outline' | 'secondary' | 'ghost' | 'link';
    onClick: (row: any) => void;
    show?: (row: any) => boolean;
}

export interface PaginationMeta {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from?: number;
    to?: number;
}

export interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

export type PaginationLinks = PaginationLink[];
