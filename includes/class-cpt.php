<?php
class SM_Student_CPT {
    public function __construct() {
        add_action('init', [$this, 'register_student_cpt']);
        add_action('add_meta_boxes', [$this, 'add_student_meta_boxes']);
        add_action('save_post', [$this, 'save_student_meta']);
    }

    public function register_student_cpt() {
        register_post_type('sinh_vien', [
            'labels' => ['name' => 'Sinh viên', 'singular_name' => 'Sinh viên'],
            'public' => true,
            'has_archive' => true,
            'menu_icon' => 'dashicons-businessman',
            'supports' => ['title', 'editor'],
        ]);
    }

    public function add_student_meta_boxes() {
        add_meta_box('sm_details', 'Thông tin sinh viên', [$this, 'render_meta_box'], 'sinh_vien', 'normal', 'high');
    }

    public function render_meta_box($post) {
        wp_nonce_field('sm_save_meta', 'sm_nonce');
        $mssv = get_post_meta($post->ID, '_sm_mssv', true);
        $lop = get_post_meta($post->ID, '_sm_lop', true);
        $ngaysinh = get_post_meta($post->ID, '_sm_ngaysinh', true);
        ?>
        <p>
            <label>Mã số sinh viên:</label>
            <input type="text" name="sm_mssv" value="<?php echo esc_attr($mssv); ?>" class="widefat">
        </p>
        <p>
            <label>Lớp/Chuyên ngành:</label>
            <select name="sm_lop" class="widefat">
                <option value="CNTT" <?php selected($lop, 'CNTT'); ?>>CNTT</option>
                <option value="Kinh tế" <?php selected($lop, 'Kinh tế'); ?>>Kinh tế</option>
                <option value="Marketing" <?php selected($lop, 'Marketing'); ?>>Marketing</option>
            </select>
        </p>
        <p>
            <label>Ngày sinh:</label>
            <input type="date" name="sm_ngaysinh" value="<?php echo esc_attr($ngaysinh); ?>" class="widefat">
        </p>
        <?php
    }

    public function save_student_meta($post_id) {
        if (!isset($_POST['sm_nonce']) || !wp_verify_nonce($_POST['sm_nonce'], 'sm_save_meta')) return;
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

        if (isset($_POST['sm_mssv'])) update_post_meta($post_id, '_sm_mssv', sanitize_text_field($_POST['sm_mssv']));
        if (isset($_POST['sm_lop'])) update_post_meta($post_id, '_sm_lop', sanitize_text_field($_POST['sm_lop']));
        if (isset($_POST['sm_ngaysinh'])) update_post_meta($post_id, '_sm_ngaysinh', sanitize_text_field($_POST['sm_ngaysinh']));
    }
}
new SM_Student_CPT();