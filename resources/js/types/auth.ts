export type User = {
    id: number;
    name: string;
    phone: string;
    role: string;
    created_at: string;
    updated_at: string;
    [key: string]: unknown;
};

export type Auth = {
    user: User;
};
