/**
 * WordPress dependencies
 */
import { Fragment } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';

/**
 * Internal dependencies
 */
import { SwitchRow, TextRow } from '../components/Fields';
import Section from '../components/Section';
import Vars from '../components/Vars';

const on = __( 'noindex', 'lw-seo' );
const off = __( 'Indexed', 'lw-seo' );

// Categories and tags have their own rows; every other public taxonomy
// (product categories, tags, attributes) is listed after them.
const BUILT_IN_TAXONOMIES = [ 'category', 'post_tag' ];

export default function ContentTab( { store } ) {
	const taxonomies = ( store.data.meta.taxonomies || [] ).filter(
		( { name } ) => ! BUILT_IN_TAXONOMIES.includes( name )
	);
	// Public post types other than posts, pages and products.
	const postTypes = store.data.meta.template_post_types || [];
	const keepTitle = __(
		'Leave empty to keep the title WordPress builds.',
		'lw-seo'
	);

	const vars = (
		<Vars
			names={ [
				'title',
				'sitename',
				'sep',
				'category',
				'author',
				'date',
				'term_title',
			] }
		/>
	);

	const imageVars = (
		<Vars
			names={ [
				'image_title',
				'image_caption',
				'image_filename',
				'title',
				'sitename',
				'sep',
			] }
		/>
	);

	return (
		<>
			<Section
				title={ __( 'Posts and pages', 'lw-seo' ) }
				description={ vars }
			>
				<TextRow
					title={ __( 'Post Title Template', 'lw-seo' ) }
					store={ store }
					name="title_post"
					mono
				/>
				<SwitchRow
					title={ __( 'Posts', 'lw-seo' ) }
					help={ __( 'Set posts to noindex by default.', 'lw-seo' ) }
					store={ store }
					name="noindex_post"
					onText={ on }
					offText={ off }
				/>
				<TextRow
					title={ __( 'Page Title Template', 'lw-seo' ) }
					store={ store }
					name="title_page"
					mono
				/>
				<SwitchRow
					title={ __( 'Pages', 'lw-seo' ) }
					help={ __( 'Set pages to noindex by default.', 'lw-seo' ) }
					store={ store }
					name="noindex_page"
					onText={ on }
					offText={ off }
				/>
			</Section>
			{ postTypes.length > 0 && (
				<Section
					title={ __( 'Custom post types', 'lw-seo' ) }
					description={ vars }
				>
					{ postTypes.map( ( { name, option, label, archive } ) => (
						<Fragment key={ name }>
							<TextRow
								title={ sprintf(
									/* translators: %s: post type name, e.g. "Books". */
									__( '%s Title Template', 'lw-seo' ),
									label
								) }
								help={ keepTitle }
								store={ store }
								name={ `title_${ option }` }
								placeholder="%%title%% %%sep%% %%sitename%%"
								mono
							/>
							{ archive && (
								<TextRow
									title={ sprintf(
										/* translators: %s: post type name, e.g. "Books". */
										__( '%s Archive Title', 'lw-seo' ),
										label
									) }
									help={ __(
										'Title of the post type archive. %%title%% is the archive title. Leave empty to keep the title WordPress builds.',
										'lw-seo'
									) }
									store={ store }
									name={ `title_ptarchive_${ name }` }
									placeholder="%%title%% %%sep%% %%sitename%%"
									mono
								/>
							) }
							<SwitchRow
								title={ label }
								help={ __(
									'Set this post type to noindex by default.',
									'lw-seo'
								) }
								store={ store }
								name={ `noindex_${ option }` }
								onText={ on }
								offText={ off }
							/>
						</Fragment>
					) ) }
				</Section>
			) }
			<Section title={ __( 'Taxonomies', 'lw-seo' ) }>
				<TextRow
					title={ __( 'Category Title Template', 'lw-seo' ) }
					store={ store }
					name="title_category"
					mono
				/>
				<SwitchRow
					title={ __( 'Categories', 'lw-seo' ) }
					help={ __( 'Set categories to noindex.', 'lw-seo' ) }
					store={ store }
					name="noindex_category"
					onText={ on }
					offText={ off }
				/>
				<TextRow
					title={ __( 'Tag Title Template', 'lw-seo' ) }
					store={ store }
					name="title_post_tag"
					mono
				/>
				<SwitchRow
					title={ __( 'Tags', 'lw-seo' ) }
					help={ __( 'Set tags to noindex.', 'lw-seo' ) }
					store={ store }
					name="noindex_post_tag"
					onText={ on }
					offText={ off }
				/>
				{ taxonomies.map( ( { name, label } ) => (
					<Fragment key={ name }>
						<TextRow
							title={ sprintf(
								/* translators: %s: taxonomy name, e.g. "Product categories". */
								__( '%s Title Template', 'lw-seo' ),
								label
							) }
							store={ store }
							name={ `title_${ name }` }
							mono
						/>
						<SwitchRow
							title={ label }
							help={ __(
								'Set this taxonomy to noindex.',
								'lw-seo'
							) }
							store={ store }
							name={ `noindex_${ name }` }
							onText={ on }
							offText={ off }
						/>
					</Fragment>
				) ) }
			</Section>
			<Section title={ __( 'Archives and special pages', 'lw-seo' ) }>
				<TextRow
					title={ __( 'Author Archive Title', 'lw-seo' ) }
					store={ store }
					name="title_author"
					mono
				/>
				<SwitchRow
					title={ __( 'Author Archives', 'lw-seo' ) }
					help={ __( 'Set author archives to noindex.', 'lw-seo' ) }
					store={ store }
					name="noindex_author"
					onText={ on }
					offText={ off }
				/>
				<TextRow
					title={ __( 'Date Archive Title', 'lw-seo' ) }
					store={ store }
					name="title_date"
					mono
				/>
				<SwitchRow
					title={ __( 'Date Archives', 'lw-seo' ) }
					help={ __( 'Set date archives to noindex.', 'lw-seo' ) }
					store={ store }
					name="noindex_date"
					onText={ on }
					offText={ off }
				/>
				<TextRow
					title={ __( 'Search Results Title', 'lw-seo' ) }
					help={
						<Vars names={ [ 'searchphrase', 'sep', 'sitename' ] } />
					}
					store={ store }
					name="title_search"
					mono
				/>
				<TextRow
					title={ __( '404 Page Title', 'lw-seo' ) }
					store={ store }
					name="title_404"
					mono
				/>
			</Section>
			<Section
				title={ __( 'Images', 'lw-seo' ) }
				description={ __(
					'Images without alt text, or with an empty alt, get one when the page is displayed. Your media library is not modified. An empty alt is how editors mark decorative images: add role="presentation" or aria-hidden="true" to an image to keep its alt empty.',
					'lw-seo'
				) }
			>
				<SwitchRow
					title={ __( 'Alt text', 'lw-seo' ) }
					help={ __(
						'Fill in missing alt text from the template.',
						'lw-seo'
					) }
					store={ store }
					name="image_alt_enabled"
				/>
				<TextRow
					title={ __( 'Alt Text Template', 'lw-seo' ) }
					help={ imageVars }
					store={ store }
					name="image_alt_template"
					mono
				/>
				<SwitchRow
					title={ __( 'Title attribute', 'lw-seo' ) }
					help={ __(
						'Add a title attribute to images that have none.',
						'lw-seo'
					) }
					store={ store }
					name="image_title_enabled"
				/>
				<TextRow
					title={ __( 'Title Attribute Template', 'lw-seo' ) }
					help={ imageVars }
					store={ store }
					name="image_title_template"
					mono
				/>
			</Section>
		</>
	);
}
