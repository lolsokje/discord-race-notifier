export type Link = {
    url: string | null;
    label: string;
    active: boolean;
};

export type Meta = {
    current_page: number;
    from: number;
    last_page: number;
    path: string;
    per_page: number;
    to: number;
    total: number;
    links: Link[];
};

export type Links = {
    first: string;
    last: string;
    prev: string | null;
    next: string | null;
};

export type PaginationResponse<T> = {
    data: T;
    meta: Meta;
    links: Links;
};
