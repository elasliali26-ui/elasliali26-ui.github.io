/* Sigharal Core: media picker for the "Assembly instructions preview" field. */
jQuery( function ( $ ) {
	$( document ).on( 'click', '.sm-preview-pick', function ( e ) {
		e.preventDefault();
		var target = $( '#' + $( this ).data( 'target' ) );
		var list = $( this ).siblings( '.sm-preview-thumbs' );
		var frame = wp.media( { multiple: 'add', library: { type: 'image' } } );
		frame.on( 'open', function () {
			var sel = frame.state().get( 'selection' );
			( target.val() || '' ).split( ',' ).filter( Boolean ).forEach( function ( id ) {
				var att = wp.media.attachment( id );
				att.fetch();
				sel.add( att );
			} );
		} );
		frame.on( 'select', function () {
			var ids = [];
			list.empty();
			frame.state().get( 'selection' ).each( function ( att ) {
				ids.push( att.id );
				var s = att.attributes.sizes || {};
				var url = ( s.thumbnail || s.full || {} ).url || att.attributes.url;
				list.append( $( '<li/>' ).append( $( '<img/>' ).attr( 'src', url ) ) );
			} );
			target.val( ids.join( ',' ) );
		} );
		frame.open();
	} );
} );
