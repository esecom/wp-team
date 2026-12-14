/* global jQuery, esecomTeamOrder */
( function ( $ ) {
	const $list = $( '.esecom-team-order__list' );
	const $status = $( '.esecom-team-order__status' );

	$list.sortable( {
		axis: 'y',
		cursor: 'grabbing',
		placeholder: 'esecom-team-order__placeholder',
		update() {
			$status.text( esecomTeamOrder.saving ).removeClass( 'is-error' );
			$.post( esecomTeamOrder.ajaxUrl, {
				action: esecomTeamOrder.action,
				nonce: esecomTeamOrder.nonce,
				ids: $list.children().map( ( i, el ) => $( el ).data( 'id' ) ).get(),
			} )
				.done( ( res ) => {
					$status.text( res && res.success ? esecomTeamOrder.saved : esecomTeamOrder.error ).toggleClass( 'is-error', ! ( res && res.success ) );
				} )
				.fail( () => $status.text( esecomTeamOrder.error ).addClass( 'is-error' ) );
		},
	} );
} )( jQuery );
