/**
 * Retrieves the translation of text.
 *
 * @see https://developer.wordpress.org/block-editor/packages/packages-i18n/
 */
import { __ } from '@wordpress/i18n';

/**
 * React hook that is used to mark the block wrapper element.
 * It provides all the necessary props like the class name.
 *
 * @see https://developer.wordpress.org/block-editor/packages/packages-block-editor/#useBlockProps
 */
import { TextareaControl, TextControl, Panel, PanelBody, PanelRow, Button } from '@wordpress/components';
import { useBlockProps, MediaUpload, InspectorControls, InnerBlocks } from '@wordpress/block-editor';
import { ServerSideRender } from '@wordpress/editor';

/**
 * Lets webpack process CSS, SASS or SCSS files referenced in JavaScript files.
 * Those files can contain any CSS code that gets applied to the editor.
 *
 * @see https://www.npmjs.com/package/@wordpress/scripts#using-css
 */
import './editor.scss';

/**
 * The edit function describes the structure of your block in the context of the
 * editor. This represents what the editor will render when the block is used.
 *
 * @see https://developer.wordpress.org/block-editor/developers/block-api/block-edit-save/#edit
 *
 * @return {WPElement} Element to render.
 */
export default function Edit({attributes, setAttributes}) {
	const onFileSelect = (img) => {
		setAttributes({
			imagePerson: JSON.stringify(img),
		});
	};

	return (
		<div { ...useBlockProps() }>
			<InspectorControls>
				<Panel>
					<PanelBody title={__('Obsah')} initialOpen={ true }>
						<PanelRow>
							<TextControl
								label={ __('Nadpis - malý')}
								value={ attributes.titleSmall}
								onChange={( content ) => setAttributes( { titleSmall: content })}
							/>
						</PanelRow>
						<PanelRow>
							<TextControl
								label={ __('Nadpis - hlavní')}
								value={ attributes.titleMain }
								onChange={( content ) => setAttributes( { titleMain: content })}
							/>
						</PanelRow>
						<PanelRow>
							<TextareaControl
								label={ __('Obsah')}
								value={ attributes.content }
								onChange={( content ) => setAttributes( { content: content })}
							/>
						</PanelRow>
					</PanelBody>
				</Panel>

				<Panel>
					<PanelBody title={__('Osoba')} initialOpen={ true }>
						<PanelRow>
							{
								(attributes.imagePerson) ? (
									<div className={"wwb_slider_buttons"}>
										<MediaUpload
											onSelect={onFileSelect}
											value={attributes.imagePerson.id}
											render={({open}) =>
												<Button
													className={"button button-primary"}
													onClick={open}
												>
													{__('Změnit obrázek')}
												</Button>
											}
										>

										</MediaUpload>
									</div>
								) : (
									<MediaUpload
										onSelect={onFileSelect}
										render={({open}) =>
											<Button
												className={"button button-primary"}
												onClick={open}
											>
												{__('Vybrat obrázek')}
											</Button>
										}
									>

									</MediaUpload>
								)
							}
						</PanelRow>
						<PanelRow>
							<TextControl
								label={ __('Jméno')}
								value={ attributes.personName}
								onChange={( content ) => setAttributes( { personName: content })}
							/>
						</PanelRow>
						<PanelRow>
							<TextControl
								label={ __('Role')}
								value={ attributes.personRole }
								onChange={( content ) => setAttributes( { personRole: content })}
							/>
						</PanelRow>
					</PanelBody>
				</Panel>
			</InspectorControls>

			<div className={"innerControlWrapper"}>
				<strong>{__('Nastavení tlačítek pod textem:')}</strong>

				<InnerBlocks
					template={[['core/buttons']]}
					allowedBlocks={['core/buttons']}
					tempalteLock={"all"}
				/>
			</div>

			<ServerSideRender
				block="webwings-blocks/wwb-main-image"
				attributes={ attributes }
			/>
		</div>
	);
}
