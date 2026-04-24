<?php
class SM_Student_Shortcode {
    public function __construct() {
        add_shortcode('danh_sach_sinh_vien', [$this, 'display_student_list']);
    }

    public function display_student_list() {
        $query = new WP_Query(['post_type' => 'sinh_vien', 'posts_per_page' => -1]);
        
        ob_start();
        if ($query->have_posts()) : ?>
            <table class="sm-table">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>MSSV</th>
                        <th>Họ tên</th>
                        <th>Lớp</th>
                        <th>Ngày sinh</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; while ($query->have_posts()) : $query->the_post(); 
                        $mssv = get_post_meta(get_the_ID(), '_sm_mssv', true);
                        $lop = get_post_meta(get_the_ID(), '_sm_lop', true);
                        $ngaysinh = get_post_meta(get_the_ID(), '_sm_ngaysinh', true);
                    ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo esc_html($mssv); ?></td>
                            <td><?php the_title(); ?></td>
                            <td><?php echo esc_html($lop); ?></td>
                            <td><?php echo esc_html($ngaysinh); ?></td>
                        </tr>
                    <?php endwhile; wp_reset_postdata(); ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Không có dữ liệu sinh viên.</p>
        <?php endif;
        return ob_get_clean();
    }
}
new SM_Student_Shortcode();