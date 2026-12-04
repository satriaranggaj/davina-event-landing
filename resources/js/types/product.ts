export interface ProductVariant {
    id?: number;
    name: string;
    price: number | string;
    stock: number;
    active?: boolean;
}

export interface Variant {
    name: string;
    price: number;
    stock: number;
    active: boolean;
    minimum_order?: number;
    minOrder?: number;
}
