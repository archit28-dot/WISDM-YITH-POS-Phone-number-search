import classNames      from 'classnames';
import { __, sprintf } from '@wordpress/i18n';

import { isMultiStockEnabled, shouldShowStockOnPos } from '../../packages/settings';

const STATUS_CLASSES = {
	outofstock : 'out-of-stock',
	instock    : 'in-stock',
	onbackorder: 'on-backorder'
};

export default function ProductStockBadge( { product } ) {
	const { stock_status, stock_quantity, type, manage_stock } = product;

	if ( !shouldShowStockOnPos() ) {
		return null;
	}

	if ( 'instock' === stock_status && !manage_stock ) {
		return null;
	}

	// Hide badge stock for variable products when the stock-status depends on its variations and the multi-stock is enabled.
	if ( 'variable' === type && false === manage_stock && isMultiStockEnabled() ) {
		return null;
	}

	const STATUS_LABELS = {
		outofstock: __( 'out of stock', 'yith-point-of-sale-for-woocommerce' ),
		// translators: %s is the stock quantity.
		instock    : sprintf( __( '%s in stock', 'yith-point-of-sale-for-woocommerce' ), stock_quantity ),
		onbackorder: __( 'on backorder', 'yith-point-of-sale-for-woocommerce' )
	};

	const statusClass = STATUS_CLASSES[ stock_status ] ?? stock_status;
	const label       = STATUS_LABELS[ stock_status ] ?? stock_quantity;

	const classes = classNames( 'stock-badge', statusClass );

	return <div className={classes}>{label}</div>
}