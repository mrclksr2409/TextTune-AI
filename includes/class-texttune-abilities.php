<?php
/**
 * TextTune AI Abilities
 *
 * Registers the abilities that let AI clients use the plugin, e.g. through an
 * MCP plugin. The hooks only fire on WordPress 6.9 and higher, older versions
 * ignore this class. Labels are translated for the admin; descriptions are
 * read by the AI and stay in English.
 *
 * @package TextTune_AI
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Guard against a duplicate copy of the plugin defining this class again.
if ( class_exists( 'TextTune_Abilities' ) ) {
    return;
}

class TextTune_Abilities {

    const CATEGORY = 'texttune';

    /**
     * Longest text for one optimization, so the answer fits into the output
     * limit of the providers.
     */
    const MAX_TEXT_LENGTH = 20000;

    /**
     * Constructor.
     */
    public function __construct() {
        add_action( 'wp_abilities_api_categories_init', array( $this, 'register_category' ) );
        add_action( 'wp_abilities_api_init', array( $this, 'register' ) );
    }

    /**
     * Register the ability category.
     */
    public function register_category() {
        wp_register_ability_category(
            self::CATEGORY,
            array(
                'label'       => 'TextTune AI',
                'description' => __( 'Bilder der Mediathek beschreiben und Texte optimieren.', 'texttune-ai' ),
            )
        );
    }

    /**
     * Register all abilities.
     */
    public function register() {
        $read   = array(
            'readonly'    => true,
            'destructive' => false,
            'idempotent'  => true,
        );
        $change = array(
            'readonly'    => false,
            'destructive' => true,
            'idempotent'  => true,
        );
        // No "destructive" value: MCP plugins may enable abilities marked as not destructive without asking.
        $paid = array(
            'readonly'   => false,
            'idempotent' => false,
        );

        $text     = array( 'type' => 'string' );
        $image_id = array(
            'type'        => 'integer',
            'minimum'     => 1,
            'description' => 'Image ID from texttune/images-query.',
        );
        $fields   = array(
            'type'        => 'array',
            'items'       => array(
                'type' => 'string',
                'enum' => TextTune_REST_API_Vision::ALLOWED_FIELDS,
            ),
            'uniqueItems' => true,
        );

        $this->add(
            'status-get',
            __( 'TextTune-AI-Einstellungen lesen', 'texttune-ai' ),
            'Read which AI provider and models TextTune AI uses, whether an API key is configured, and the prompts for texts and images. The prompts describe the tone the site owner wants, so you can also follow them when you write a text yourself. Free of charge.',
            array(),
            array(),
            array(
                'provider'           => $text,
                'text_model'         => $text,
                'image_model'        => $text,
                'api_key_configured' => array(
                    'type'        => 'boolean',
                    'description' => 'If false, texttune/image-analyze and texttune/text-optimize do not work until the owner enters a key in the WordPress admin.',
                ),
                'image_fields'       => array(
                    'description' => 'Fields that are analyzed by default.',
                ) + $fields,
                'image_prompt'       => $text,
                'text_prompts'       => array(
                    'type'  => 'array',
                    'items' => array(
                        'type'       => 'object',
                        'properties' => array(
                            'post_type' => $text,
                            'prompt'    => $text,
                        ),
                    ),
                ),
            ),
            $read,
            'can_manage'
        );

        $this->add(
            'images-query',
            __( 'Bilder und fehlende Alt-Texte finden', 'texttune-ai' ),
            'Find images in the media library, newest first, with their alt text, title, caption and description. By default only images without an alt text; set missing_alt to false for all images. An empty alt text can be intended for purely decorative images. Free of charge.',
            array(
                'missing_alt' => array(
                    'type'        => 'boolean',
                    'default'     => true,
                    'description' => 'true: only images without an alt text. false: all images.',
                ),
                'search'      => array(
                    'type'        => 'string',
                    'description' => 'Text in the title, caption, description or file name.',
                ),
                'page'        => array(
                    'type'    => 'integer',
                    'minimum' => 1,
                    'default' => 1,
                ),
                'per_page'    => array(
                    'type'    => 'integer',
                    'minimum' => 1,
                    'maximum' => 100,
                    'default' => 20,
                ),
            ),
            array(),
            array(
                'images' => array(
                    'type'  => 'array',
                    'items' => $this->image_schema(),
                ),
                'total'  => array(
                    'type'        => 'integer',
                    'description' => 'Number of matching images on all pages.',
                ),
            ),
            $read,
            'can_upload'
        );

        $this->add(
            'image-analyze',
            __( 'Bild mit KI analysieren (kostenpflichtig)', 'texttune-ai' ),
            'Let the AI provider configured in TextTune AI look at one image (JPEG, PNG, GIF or WebP) and suggest alt text, title, caption and description. COSTS MONEY: every call is a new paid request on the API account of the site owner, and the image and its file name are sent to OpenAI or Anthropic. Agree on the number of images with the user first. By default nothing is saved. To save suggestions the user has approved, use texttune/image-update instead of analyzing again. With save, empty fields are filled at once; filled fields are kept unless they are listed in overwrite_fields.',
            array(
                'id'               => $image_id,
                'fields'           => array(
                    'minItems'    => 1,
                    'description' => 'Fields to suggest. Default: the fields enabled in the settings.',
                ) + $fields,
                'locale'           => array(
                    'type'        => 'string',
                    'pattern'     => '^[a-z]{2,3}(_[A-Za-z0-9]{2,8}){0,2}$',
                    'description' => 'Language of the suggestions as a WordPress locale, e.g. "en_US". Default: the language of the site.',
                ),
                'save'             => array(
                    'type'        => 'boolean',
                    'default'     => false,
                    'description' => 'true saves the suggestions to the image without a preview.',
                ),
                'overwrite_fields' => array(
                    'description' => 'Fields whose current value may be replaced, only with save. The old value cannot be restored. Titles are usually filled with the file name.',
                ) + $fields,
            ),
            array( 'id' ),
            array(
                'suggestions'  => array(
                    'type'        => 'object',
                    'properties'  => array_fill_keys( TextTune_REST_API_Vision::ALLOWED_FIELDS, $text ),
                    'description' => 'Suggestion for each requested field, empty if the AI provider had none.',
                ),
                'saved_fields' => $fields,
                'kept_fields'  => array(
                    'description' => 'With save: fields whose suggestion was not saved because they were already filled.',
                ) + $fields,
                'image'        => $this->image_schema(),
            ),
            $paid,
            'can_upload'
        );

        $this->add(
            'image-update',
            __( 'Bild-Metadaten speichern', 'texttune-ai' ),
            'Save alt text, title, caption or description of an image, e.g. suggestions from texttune/image-analyze or your own texts. Only the submitted fields change, live immediately. If a field is already filled, the call fails unless the field is listed in overwrite_fields; the old value cannot be restored. Free of charge.',
            array(
                'id'               => $image_id,
                'alt'              => array(
                    'description' => 'Alternative text, plain text.',
                ) + $this->filled_text_schema(),
                'title'            => $this->filled_text_schema(),
                'caption'          => array(
                    'description' => 'Plain text.',
                ) + $this->filled_text_schema(),
                'description'      => array(
                    'description' => 'Text or simple HTML as allowed in posts.',
                ) + $this->filled_text_schema(),
                'overwrite_fields' => array(
                    'description' => 'Submitted fields whose current value may be replaced. Titles are usually filled with the file name.',
                ) + $fields,
            ),
            array( 'id' ),
            array( 'image' => $this->image_schema() ),
            $change,
            'can_upload'
        );

        $this->add(
            'text-optimize',
            __( 'Text mit KI optimieren (kostenpflichtig)', 'texttune-ai' ),
            'Let the AI provider configured in TextTune AI rewrite a text with the prompt the site owner has set for the post type. COSTS MONEY: every call is a paid request on the API account of the site owner, and the text is sent to OpenAI or Anthropic. Only use it if the user asks for TextTune; otherwise write the text yourself, following the prompts from texttune/status-get. Nothing is saved, the result is only returned.',
            array(
                'content'   => array(
                    'type'        => 'string',
                    'pattern'     => '\S',
                    'maxLength'   => self::MAX_TEXT_LENGTH,
                    'description' => 'Text or HTML, block markup included. HTML that is not allowed in posts is removed. Split longer texts.',
                ),
                'post_type' => array(
                    'type'        => 'string',
                    'default'     => 'post',
                    'description' => 'Post type whose prompt is used, see text_prompts in texttune/status-get.',
                ),
            ),
            array( 'content' ),
            array( 'content' => $text ),
            $paid,
            'can_edit_posts'
        );
    }

    /**
     * Register one ability. "image-update" is handled by the method image_update().
     *
     * @param string $name        Name without the namespace.
     * @param string $label       Translated label.
     * @param string $description Description for the AI.
     * @param array  $input       Input properties.
     * @param array  $required    Required input properties.
     * @param array  $output      Output properties.
     * @param array  $annotations Behavior hints.
     * @param string $permission  Method that checks the permission.
     */
    private function add( $name, $label, $description, $input, $required, $output, $annotations, $permission ) {
        $args = array(
            'label'               => $label,
            'description'         => $description,
            'category'            => self::CATEGORY,
            'output_schema'       => array(
                'type'       => 'object',
                'properties' => $output,
            ),
            'execute_callback'    => array( $this, str_replace( '-', '_', $name ) ),
            'permission_callback' => array( $this, $permission ),
            'meta'                => array( 'annotations' => $annotations ),
        );

        if ( ! empty( $input ) ) {
            $args['input_schema'] = array(
                'type'                 => 'object',
                'properties'           => $input,
                'additionalProperties' => false,
            );
            if ( ! empty( $required ) ) {
                $args['input_schema']['required'] = $required;
            } else {
                $args['input_schema']['default'] = array();
            }
        }

        wp_register_ability( 'texttune/' . $name, $args );
    }

    // Permissions: the same capabilities as in the admin and the REST API.

    /**
     * Whether the user can open the settings page.
     *
     * @return bool
     */
    public function can_manage() {
        return current_user_can( 'manage_options' );
    }

    /**
     * Whether the user can use the media library. Single images are checked in the callbacks.
     *
     * @return bool
     */
    public function can_upload() {
        return current_user_can( 'upload_files' );
    }

    /**
     * Whether the user can optimize texts.
     *
     * @return bool
     */
    public function can_edit_posts() {
        return current_user_can( 'edit_posts' );
    }

    // Callbacks. The Abilities API has already checked the input against the schema.

    /**
     * Read the settings, without any part of the API key.
     *
     * @return array
     */
    public function status_get() {
        $settings = get_option( 'texttune_ai_settings', array() );
        $vision   = isset( $settings['vision'] ) && is_array( $settings['vision'] ) ? $settings['vision'] : array();
        $model    = isset( $settings['model'] ) ? (string) $settings['model'] : 'gpt-4o';
        $api_key  = TextTune_Encryption::decrypt( isset( $settings['api_key'] ) ? $settings['api_key'] : '' );

        $prompts = array();
        foreach ( $this->text_post_types() as $post_type ) {
            $prompts[] = array(
                'post_type' => $post_type,
                'prompt'    => ! empty( $settings['prompts'][ $post_type ] )
                    ? (string) $settings['prompts'][ $post_type ]
                    : TextTune_REST_API::DEFAULT_PROMPT,
            );
        }

        return array(
            'provider'           => isset( $settings['provider'] ) ? (string) $settings['provider'] : 'openai',
            'text_model'         => $model,
            'image_model'        => ! empty( $vision['model'] ) ? (string) $vision['model'] : $model,
            'api_key_configured' => ! empty( $api_key ),
            'image_fields'       => $this->default_fields(),
            'image_prompt'       => ! empty( $vision['prompt'] ) ? (string) $vision['prompt'] : TextTune_REST_API_Vision::DEFAULT_PROMPT,
            'text_prompts'       => $prompts,
        );
    }

    /**
     * Find images.
     *
     * @param array $input Input.
     * @return array
     */
    public function images_query( $input = array() ) {
        $input  = (array) $input;
        $search = isset( $input['search'] ) ? sanitize_text_field( $input['search'] ) : '';

        // The same statuses as in the media library.
        $statuses = array( 'inherit' );
        if ( current_user_can( get_post_type_object( 'attachment' )->cap->read_private_posts ) ) {
            $statuses[] = 'private';
        }

        $args = array(
            'post_type'      => 'attachment',
            'post_mime_type' => 'image',
            'post_status'    => $statuses,
            'orderby'        => array(
                'date' => 'DESC',
                'ID'   => 'DESC',
            ),
            'posts_per_page' => isset( $input['per_page'] ) ? (int) $input['per_page'] : 20,
            'paged'          => isset( $input['page'] ) ? (int) $input['page'] : 1,
        );

        if ( ! isset( $input['missing_alt'] ) || rest_sanitize_boolean( $input['missing_alt'] ) ) {
            $args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
                'relation' => 'OR',
                array(
                    'key'     => '_wp_attachment_image_alt',
                    'compare' => 'NOT EXISTS',
                ),
                array(
                    'key'   => '_wp_attachment_image_alt',
                    'value' => '',
                ),
            );
        }

        if ( '' !== $search ) {
            $args['s'] = $search;
            // Search file names too, like the media library does.
            add_filter( 'wp_allow_query_attachment_by_filename', '__return_true' );
        }

        $query = new WP_Query( $args );
        remove_filter( 'wp_allow_query_attachment_by_filename', '__return_true' );

        return array(
            'images' => array_map( array( $this, 'format_image' ), $query->posts ),
            'total'  => (int) $query->found_posts,
        );
    }

    /**
     * Analyze an image and optionally save the suggestions.
     *
     * @param array $input Input.
     * @return array|WP_Error
     */
    public function image_analyze( $input ) {
        $input = (array) $input;
        $image = $this->get_image( $input['id'] );
        if ( is_wp_error( $image ) ) {
            return $image;
        }

        $fields    = ! empty( $input['fields'] ) ? $input['fields'] : $this->default_fields();
        $overwrite = isset( $input['overwrite_fields'] ) ? $input['overwrite_fields'] : array();
        // The schema check also accepts "false" as text.
        $save      = isset( $input['save'] ) && rest_sanitize_boolean( $input['save'] );

        // Everything is checked before the paid request.
        if ( $overwrite && ! $save ) {
            return new WP_Error( 'texttune_invalid_input', __( 'overwrite_fields ist nur zusammen mit save möglich.', 'texttune-ai' ) );
        }
        $error = $this->check_overwrite( $overwrite, $fields );
        if ( is_wp_error( $error ) ) {
            return $error;
        }
        if ( $save && ! array_diff( $fields, $this->protected_fields( $image->ID, $fields, $overwrite ) ) ) {
            return new WP_Error( 'texttune_nothing_to_save', __( 'Alle gewünschten Felder sind bereits befüllt, es würde nichts gespeichert. Das Bild wurde nicht analysiert.', 'texttune-ai' ) );
        }

        $params = array(
            'attachment_id' => $image->ID,
            'fields'        => $fields,
            'save'          => $save,
            'overwrite_map' => array_fill_keys( $overwrite, 'overwrite' ),
        );
        if ( isset( $input['locale'] ) ) {
            $params['locale'] = $input['locale'];
        }

        $data = $this->rest_request( '/texttune/v1/analyze-image', $params );
        if ( is_wp_error( $data ) ) {
            return $data;
        }

        $suggestions = array_intersect_key( $data['generated'], array_flip( $fields ) );
        return array(
            'suggestions'  => $this->plain_fields( $suggestions ),
            'saved_fields' => $data['applied'],
            'kept_fields'  => $save ? array_values( array_diff( array_keys( array_filter( $suggestions, 'strlen' ) ), $data['applied'] ) ) : array(),
            'image'        => $this->format_image( get_post( $image->ID ) ),
        );
    }

    /**
     * Save submitted metadata of an image. Everything is checked before the first write.
     *
     * @param array $input Input.
     * @return array|WP_Error
     */
    public function image_update( $input ) {
        $input = (array) $input;
        $image = $this->get_image( $input['id'] );
        if ( is_wp_error( $image ) ) {
            return $image;
        }

        $values    = array_intersect_key( $input, array_flip( TextTune_REST_API_Vision::ALLOWED_FIELDS ) );
        $fields    = array_keys( $values );
        $overwrite = isset( $input['overwrite_fields'] ) ? $input['overwrite_fields'] : array();
        if ( ! $values ) {
            return new WP_Error( 'texttune_invalid_input', __( 'Bitte mindestens ein Feld angeben: alt, title, caption oder description.', 'texttune-ai' ) );
        }
        $error = $this->check_overwrite( $overwrite, $fields );
        if ( is_wp_error( $error ) ) {
            return $error;
        }

        // Sanitizing removes markup silently, here the AI has to know.
        $invalid = array();
        foreach ( $values as $field => $value ) {
            $clean = 'description' === $field ? wp_kses_post( $value ) : sanitize_text_field( $value );
            if ( $this->comparable( $clean ) !== $this->comparable( $value ) ) {
                $invalid[] = $field;
            }
        }
        if ( $invalid ) {
            return new WP_Error(
                'texttune_invalid_field',
                sprintf(
                    /* translators: %s: field names. */
                    __( 'Diese Felder enthalten nicht erlaubtes HTML oder Sonderzeichen: %s. Es wurde nichts gespeichert.', 'texttune-ai' ),
                    implode( ', ', $invalid )
                )
            );
        }

        $protected = $this->protected_fields( $image->ID, $fields, $overwrite );
        if ( $protected ) {
            return new WP_Error(
                'texttune_field_filled',
                sprintf(
                    /* translators: %s: field names. */
                    __( 'Diese Felder sind bereits befüllt: %s. Es wurde nichts gespeichert. Zum Ersetzen die Felder in overwrite_fields angeben.', 'texttune-ai' ),
                    implode( ', ', $protected )
                )
            );
        }

        TextTune_REST_API_Vision::apply_fields(
            $image->ID,
            $values,
            TextTune_Image_Analyzer::get_current_fields( $image->ID ),
            array_fill_keys( $overwrite, 'overwrite' )
        );
        return array( 'image' => $this->format_image( get_post( $image->ID ) ) );
    }

    /**
     * Optimize a text.
     *
     * @param array $input Input.
     * @return array|WP_Error
     */
    public function text_optimize( $input ) {
        $input      = (array) $input;
        $post_type  = isset( $input['post_type'] ) ? $input['post_type'] : 'post';
        $post_types = $this->text_post_types();
        if ( ! in_array( $post_type, $post_types, true ) ) {
            return new WP_Error(
                'texttune_invalid_input',
                sprintf(
                    /* translators: %s: post type names. */
                    __( 'Unbekannter Inhaltstyp. Möglich sind: %s.', 'texttune-ai' ),
                    implode( ', ', $post_types )
                )
            );
        }

        $data = $this->rest_request(
            '/texttune/v1/optimize',
            array(
                'content'   => $input['content'],
                'post_type' => $post_type,
            )
        );
        return is_wp_error( $data ) ? $data : array( 'content' => (string) $data['content'] );
    }

    // Helpers.

    /**
     * Call a REST route of the plugin, including its permission check.
     *
     * @param string $route  Route.
     * @param array  $params Parameters.
     * @return array|WP_Error
     */
    private function rest_request( $route, $params ) {
        $request = new WP_REST_Request( 'POST', $route );
        $request->set_body_params( $params );
        $response = rest_do_request( $request );
        if ( ! $response->is_error() ) {
            return $response->get_data();
        }

        // Providers quote a rejected API key in their error messages, partly masked.
        $error = $response->as_error();
        return new WP_Error(
            $error->get_error_code(),
            preg_replace( '/\S*(?:\bsk-|\*\*)\S*/', '[API-Key]', $error->get_error_message() )
        );
    }

    /**
     * Get an image the user may edit.
     *
     * @param int $id Attachment ID.
     * @return WP_Post|WP_Error
     */
    private function get_image( $id ) {
        $post = get_post( (int) $id );
        if ( ! $post || 'attachment' !== $post->post_type || 'trash' === $post->post_status || 0 !== strpos( $post->post_mime_type, 'image/' ) ) {
            return new WP_Error( 'texttune_not_found', __( 'In der Mediathek gibt es kein Bild mit dieser ID.', 'texttune-ai' ) );
        }
        if ( ! current_user_can( 'edit_post', $post->ID ) ) {
            return new WP_Error( 'texttune_forbidden', __( 'Du hast keine Berechtigung, diesen Anhang zu bearbeiten.', 'texttune-ai' ) );
        }
        return $post;
    }

    /**
     * Fields that are analyzed by default. As in the REST API, no selection means all fields.
     *
     * @return array
     */
    private function default_fields() {
        $settings = get_option( 'texttune_ai_settings', array() );
        $enabled  = isset( $settings['vision']['enabled_fields'] ) ? (array) $settings['vision']['enabled_fields'] : array();
        $enabled  = array_values( array_intersect( TextTune_REST_API_Vision::ALLOWED_FIELDS, $enabled ) );
        return $enabled ? $enabled : TextTune_REST_API_Vision::ALLOWED_FIELDS;
    }

    /**
     * Post types with a prompt, as on the settings page.
     *
     * @return array
     */
    private function text_post_types() {
        return array_values( array_diff( get_post_types( array( 'public' => true ) ), array( 'attachment' ) ) );
    }

    /**
     * Check that only requested fields are to be overwritten.
     *
     * @param array $overwrite Fields to overwrite.
     * @param array $fields    Requested fields.
     * @return true|WP_Error
     */
    private function check_overwrite( $overwrite, $fields ) {
        $unknown = array_diff( $overwrite, $fields );
        if ( ! $unknown ) {
            return true;
        }
        return new WP_Error(
            'texttune_invalid_input',
            sprintf(
                /* translators: %s: field names. */
                __( 'overwrite_fields enthält Felder, die nicht Teil dieser Anfrage sind: %s.', 'texttune-ai' ),
                implode( ', ', $unknown )
            )
        );
    }

    /**
     * Requested fields that are already filled and must not be overwritten.
     *
     * @param int   $id        Attachment ID.
     * @param array $fields    Requested fields.
     * @param array $overwrite Fields to overwrite.
     * @return array
     */
    private function protected_fields( $id, $fields, $overwrite ) {
        $filled = array_filter( array_map( 'trim', TextTune_Image_Analyzer::get_current_fields( $id ) ), 'strlen' );
        return array_values( array_diff( array_intersect( $fields, array_keys( $filled ) ), $overwrite ) );
    }

    /**
     * Text without differences in white space and HTML entities.
     *
     * @param string $text Text.
     * @return string
     */
    private function comparable( $text ) {
        return trim( preg_replace( '/\s+/', ' ', html_entity_decode( $text, ENT_QUOTES, 'UTF-8' ) ) );
    }

    /**
     * Metadata as ability output: plain text without HTML entities, only the description is HTML.
     *
     * @param array $values Field => value.
     * @return array
     */
    private function plain_fields( $values ) {
        foreach ( $values as $field => $value ) {
            if ( 'description' !== $field ) {
                $values[ $field ] = html_entity_decode( $value, ENT_QUOTES, 'UTF-8' );
            }
        }
        return $values;
    }

    /**
     * Image as ability output.
     *
     * @param WP_Post $post Attachment.
     * @return array
     */
    private function format_image( $post ) {
        return array(
            'id'          => $post->ID,
            'filename'    => wp_basename( (string) get_attached_file( $post->ID ) ),
            'url'         => (string) wp_get_attachment_url( $post->ID ),
            'mime_type'   => $post->post_mime_type,
        ) + $this->plain_fields( TextTune_Image_Analyzer::get_current_fields( $post->ID ) ) + array(
            'attached_to' => (int) $post->post_parent,
            'uploaded_at' => (string) get_post_time( 'c', false, $post ),
            'can_edit'    => current_user_can( 'edit_post', $post->ID ),
        );
    }

    /**
     * Output schema of an image.
     *
     * @return array
     */
    private function image_schema() {
        $text = array( 'type' => 'string' );
        return array(
            'type'       => 'object',
            'properties' => array(
                'id'          => array( 'type' => 'integer' ),
                'filename'    => $text,
                'url'         => $text,
                'mime_type'   => $text,
                'alt'         => $text,
                'title'       => $text,
                'caption'     => $text,
                'description' => $text,
                'attached_to' => array(
                    'type'        => 'integer',
                    'description' => 'ID of the post the image was uploaded to, 0 if none.',
                ),
                'uploaded_at' => $text,
                'can_edit'    => array(
                    'type'        => 'boolean',
                    'description' => 'Whether you may analyze and change this image.',
                ),
            ),
        );
    }

    /**
     * Input schema of a text that must not be blank.
     *
     * @return array
     */
    private function filled_text_schema() {
        return array(
            'type'    => 'string',
            'pattern' => '\S',
        );
    }
}
