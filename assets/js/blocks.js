/**
 * KMD Auth — Gutenberg block editor registration. No JSX/build step:
 * everything here uses the global wp.element/wp.blockEditor/wp.components
 * objects directly, matching the @wordpress/block-editor and
 * @wordpress/components packages a build step would otherwise bundle.
 * The actual markup is always server-rendered (see BlockManager) — this
 * file only drives the editor's inspector controls and live preview.
 */
( function ( blocks, element, blockEditor, components, serverSideRender, i18n ) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;
	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;
	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var TextControl = components.TextControl;
	var ToggleControl = components.ToggleControl;
	var ServerSideRender = serverSideRender;

	// From TemplateRegistry, by way of BlockManager.
	var TEMPLATE_OPTIONS = window.KMDAuthBlocks.templates;

	function commonControls( props, extra ) {
		var attributes = props.attributes;
		var setAttributes = props.setAttributes;

		return el(
			InspectorControls,
			{},
			el(
				PanelBody,
				{ title: __( 'KMD Auth Settings', 'kmd-auth' ) },
				el( SelectControl, {
					label: __( 'Template', 'kmd-auth' ),
					value: attributes.template,
					options: TEMPLATE_OPTIONS,
					onChange: function ( value ) { setAttributes( { template: value } ); }
				} ),
				el( TextControl, {
					label: __( 'Redirect URL', 'kmd-auth' ),
					value: attributes.redirect,
					onChange: function ( value ) { setAttributes( { redirect: value } ); }
				} ),
				el( ToggleControl, {
					label: __( 'Show Social Login', 'kmd-auth' ),
					checked: !! attributes.socialLogin,
					onChange: function ( value ) { setAttributes( { socialLogin: value } ); }
				} ),
				extra || null
			)
		);
	}

	function preview( name, attributes ) {
		// Disabled, so clicking the preview selects the block instead of
		// following its links or submitting its form.
		return el( components.Disabled, {}, el( ServerSideRender, { block: name, attributes: attributes } ) );
	}

	function registerAuthBlock( name, title, icon, extraControlsFactory ) {
		var attributes = {
			template: { type: 'string', default: '' },
			redirect: { type: 'string', default: '' },
			socialLogin: { type: 'boolean', default: true },
			className: { type: 'string', default: '' }
		};

		// Must match BlockManager exactly — the preview request is rejected
		// if it contains an attribute the server doesn't know.
		if ( 'kmd-auth/auth' === name ) {
			attributes.mode = { type: 'string', default: 'login' };
		}

		blocks.registerBlockType( name, {
			apiVersion: 3,
			title: title,
			icon: icon,
			category: 'widgets',
			attributes: attributes,
			edit: function ( props ) {
				var blockProps = useBlockProps();

				return el(
					'div',
					blockProps,
					commonControls( props, extraControlsFactory ? extraControlsFactory( props ) : null ),
					preview( name, props.attributes )
				);
			},
			save: function () {
				return null; // Dynamic block — rendered entirely server-side.
			}
		} );
	}

	registerAuthBlock( 'kmd-auth/login', __( 'KMD Login', 'kmd-auth' ), 'lock' );
	registerAuthBlock( 'kmd-auth/register', __( 'KMD Register', 'kmd-auth' ), 'admin-users' );

	registerAuthBlock( 'kmd-auth/auth', __( 'KMD Auth', 'kmd-auth' ), 'admin-network', function ( props ) {
		return el( SelectControl, {
			label: __( 'Mode', 'kmd-auth' ),
			value: props.attributes.mode,
			options: [
				{ label: __( 'Login', 'kmd-auth' ), value: 'login' },
				{ label: __( 'Register', 'kmd-auth' ), value: 'register' },
				{ label: __( 'Forgot Password', 'kmd-auth' ), value: 'forgot' }
			],
			onChange: function ( value ) { props.setAttributes( { mode: value } ); }
		} );
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.serverSideRender, window.wp.i18n );
