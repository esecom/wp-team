/**
 * Filter nach Abteilung und Suche in der Team-Übersicht (ohne Abhängigkeiten).
 */
document
	.querySelectorAll( '.wp-block-esecom-team-team-list' )
	.forEach( ( block ) => {
		const buttons = block.querySelectorAll( '.esecom-team__filter button' );
		const search = block.querySelector( '[data-esecom-team-search]' );
		if ( ! buttons.length && ! search ) {
			return;
		}

		const empty = block.querySelector( '.esecom-team__empty' );
		let filter = '';

		const apply = () => {
			const term = search ? search.value.trim().toLowerCase() : '';
			let visible = 0;

			block.querySelectorAll( '.esecom-team-card' ).forEach( ( card ) => {
				const departments = ( card.dataset.departments || '' ).split(
					' '
				);
				const show =
					( ! filter || departments.includes( filter ) ) &&
					( ! term ||
						( card.dataset.search || '' ).includes( term ) );
				card.hidden = ! show;
				visible += show ? 1 : 0;
			} );

			block
				.querySelectorAll( '.esecom-team__group' )
				.forEach( ( group ) => {
					group.hidden = ! group.querySelector(
						'.esecom-team-card:not([hidden])'
					);
				} );

			if ( empty ) {
				empty.hidden = visible > 0;
			}
		};

		buttons.forEach( ( button ) => {
			button.addEventListener( 'click', () => {
				filter = button.dataset.filter || '';
				buttons.forEach( ( b ) => {
					const active = b === button;
					b.classList.toggle( 'is-active', active );
					b.setAttribute( 'aria-pressed', active ? 'true' : 'false' );
				} );
				apply();
			} );
		} );

		if ( search ) {
			search.addEventListener( 'input', apply );
		}
	} );
