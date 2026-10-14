/**
 * Byline panel in the editor sidebar: Automatic, Always show, or Never show,
 * plus what the automatic check found when the post was last saved. With
 * Byline Feed active, it also says when Byline Feed's Attribution panel has
 * been set by hand, since that setting then decides.
 *
 * No build step: plain JavaScript against the wp.* globals.
 */
( function ( wp ) {
	var Panel =
		( wp.editor && wp.editor.PluginDocumentSettingPanel ) ||
		( wp.editPost && wp.editPost.PluginDocumentSettingPanel );

	if ( ! Panel || ! wp.plugins ) {
		return;
	}

	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var sprintf = wp.i18n.sprintf;
	var _n = wp.i18n._n;
	var RadioControl = wp.components.RadioControl;
	var useSelect = wp.data.useSelect;
	var useDispatch = wp.data.useDispatch;

	function BylinePanel() {
		var meta = useSelect( function ( select ) {
			return select( 'core/editor' ).getEditedPostAttribute( 'meta' );
		}, [] );
		var editPost = useDispatch( 'core/editor' ).editPost;

		if ( ! meta || typeof meta.first_person_byline === 'undefined' ) {
			return null;
		}

		var settings = window.firstPersonByline || {};
		var attribution = settings.bylineFeed ? meta._byline_author_mode || '' : '';
		var mode = meta.first_person_byline || 'auto';
		var count = typeof meta.first_person_byline_count === 'number' ? meta.first_person_byline_count : -1;
		var found;

		if ( count < 0 ) {
			found = __( 'Not checked yet. The post is checked each time it is saved.', 'first-person-byline' );
		} else if ( count === 0 ) {
			found = __( 'At the last save, no first-person words were found, so the byline is hidden.', 'first-person-byline' );
		} else {
			found = sprintf(
				/* translators: %d: number of first-person words. */
				_n( 'At the last save, %d first-person word was found, so the byline shows.', 'At the last save, %d first-person words were found, so the byline shows.', count, 'first-person-byline' ),
				count
			);
		}

		return el(
			Panel,
			{ name: 'first-person-byline', title: __( 'Byline', 'first-person-byline' ) },
			el( RadioControl, {
				selected: mode,
				options: [
					{ label: __( 'Automatic: only for first-person writing', 'first-person-byline' ), value: 'auto' },
					{ label: __( 'Always show', 'first-person-byline' ), value: 'show' },
					{ label: __( 'Never show', 'first-person-byline' ), value: 'hide' },
				],
				onChange: function ( value ) {
					editPost( { meta: { first_person_byline: value } } );
				},
			} ),
			mode === 'auto' ? el( 'p', { style: { marginTop: '12px' } }, found ) : null,
			attribution
				? el(
						'p',
						{ style: { marginTop: '12px' } },
						attribution === 'organization'
							? __( 'The Attribution panel credits this post to the site, so the byline is hidden whatever is chosen here.', 'first-person-byline' )
							: __( 'The Attribution panel credits this post to its authors, so the byline shows whatever is chosen here.', 'first-person-byline' )
				  )
				: null,
			el(
				'p',
				{ style: { color: '#757575', fontSize: '12px' } },
				__( 'Quotations, sources, and Roman numerals (“chapter I”) are not counted.', 'first-person-byline' )
			)
		);
	}

	wp.plugins.registerPlugin( 'first-person-byline', { render: BylinePanel, icon: 'admin-users' } );
} )( window.wp );
