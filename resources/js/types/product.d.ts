import { Pagination } from './pagination';

export interface SingleProduct {
	category_id: number;
	name: string;
	slug: string;
	image: string;
	base_price: float;
	is_active: boolean;
	description: string;
}
export interface Product extends Pagination {
	data: SingleProduct[];
}
