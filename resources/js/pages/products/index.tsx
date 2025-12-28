import TablePagination from '@/components/table-pagination';
import { Button } from '@/components/ui/button';
import {
	Card,
	CardAction,
	CardContent,
	CardHeader,
	CardTitle,
} from '@/components/ui/card';
import {
	Table,
	TableBody,
	TableCell,
	TableHead,
	TableHeader,
	TableRow,
} from '@/components/ui/table';
import { usePermissions } from '@/hooks/user-permissions';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Product } from '@/types/product';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { useEffect } from 'react';
import { toast } from 'sonner';

const breadcrumbs: BreadcrumbItem[] = [
	{
		title: 'Products',
		href: '/products',
	},
];

function deleteProduct(id: number) {
	if (confirm('Are you sure you want to delete this product?')) {
		router.delete(`/products/${id}`);
	}
}

export default function Products({ products }: { products: Product }) {
	const { flash } = usePage<{ flash: { message?: string; error: string } }>()
		.props;

	const { can } = usePermissions();

	useEffect(() => {
		if (flash.message) {
			toast.success(flash.message);
		}
	}, [flash.message]);

	return (
		<AppLayout breadcrumbs={breadcrumbs}>
			<Head title="Products" />
			<div className="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
				<Card>
					<CardHeader className="flex items-center justify-between">
						<CardTitle>Products Managements</CardTitle>
						<CardAction>
							{can('create_products') && (
								<Link href={'/products/create'}>
									<Button variant={'default'}>Add New</Button>
								</Link>
							)}
						</CardAction>
					</CardHeader>
					<hr />
					<CardContent>
						<Table>
							<TableHeader className="bg-slate-500 dark:bg-slate-700">
								<TableRow>
									<TableHead className="font-bold text-white">
										ID
									</TableHead>
									<TableHead className="font-bold text-white">
										Name
									</TableHead>
									<TableHead className="font-bold text-white">
										Slug
									</TableHead>

									<TableHead className="font-bold text-white">
										Created At
									</TableHead>
									<TableHead className="font-bold text-white">
										Actions
									</TableHead>
								</TableRow>
							</TableHeader>
							<TableBody>
								{products.data.map((product, index) => (
									<TableRow
										key={index + 1}
										className="odd:bg-slate-100 dark:odd:bg-slate-800"
									>
										<TableCell>{product.id}</TableCell>
										<TableCell>{product.name}</TableCell>
										<TableCell>{product.slug}</TableCell>
										<TableCell>
											{product.created_at}
										</TableCell>
										<TableCell>
											{can('edit_products') && (
												<Link
													href={`/products/${product.id}/edit`}
												>
													<Button
														variant={'outline'}
														size={'sm'}
													>
														Edit
													</Button>
												</Link>
											)}
											{can('delete_users') && (
												<Button
													className="ms-2"
													variant={'destructive'}
													size={'sm'}
													onClick={() =>
														deleteProduct(
															product.id,
														)
													}
												>
													Delete
												</Button>
											)}
										</TableCell>
									</TableRow>
								))}
							</TableBody>
						</Table>
					</CardContent>
					{products.data.length > 0 ? (
						<TablePagination
							total={products.total}
							from={products.from}
							to={products.to}
							links={products.links}
						/>
					) : (
						<div className="flex h-full items-center justify-center">
							No Results Found!
						</div>
					)}
				</Card>
			</div>
		</AppLayout>
	);
}
