export interface SingleVariation {
	product_id: number;
	sku: string;
	price: number;
	quantity: number;
}
export interface Variation {
	data: SingleVariation[];
}
