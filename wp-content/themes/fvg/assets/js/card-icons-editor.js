/**
 * Editor only: a tip under the icon in a Mission, Vision or Values card while it's selected.
 */
( function ( { blockEditor, compose, data, element, hooks, i18n } ) {
	const { createElement: el, Fragment } = element;

	const IconTip = ( { clientId } ) => {
		const inCard = data.useSelect(
			( select ) => {
				const { getBlockAttributes, getBlockParentsByBlockName } = select( blockEditor.store );
				return getBlockParentsByBlockName( clientId, 'core/columns' ).some( ( id ) =>
					( getBlockAttributes( id )?.className || '' ).split( ' ' ).includes( 'fvg-pillars' )
				);
			},
			[ clientId ]
		);
		return inCard
			? el(
				'p',
				{ className: 'fvg-icon-tip', contentEditable: false },
				i18n.__( 'Best icon: thin black outline, transparent PNG, at least 200px wide. It may look small here, but the website trims it and sizes it to match.', 'fvg' )
			)
			: null;
	};

	hooks.addFilter(
		'editor.BlockEdit',
		'fvg/icon-tip',
		compose.createHigherOrderComponent(
			( BlockEdit ) => ( props ) =>
				props.name === 'core/image' && props.isSelected
					? el( Fragment, null, el( BlockEdit, props ), el( IconTip, { clientId: props.clientId } ) )
					: el( BlockEdit, props ),
			'withIconTip'
		)
	);
} )( window.wp );
