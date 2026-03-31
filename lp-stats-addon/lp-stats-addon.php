<?php
/**
 * Plugin Name: LearnPress Stats Dashboard
 * Description: Hiển thị thống kê LearnPress
 * Version: 1.0
 * Author: haiduong
 */

if (!defined('ABSPATH')) exit;


// Tổng số khóa học
function lp_get_total_courses() {
    $args = array(
        'post_type' => 'lp_course',
        'post_status' => 'publish',
        'posts_per_page' => -1
    );
    return count(get_posts($args));
}

// Tổng số học viên
function lp_get_total_students() {
    global $wpdb;

    $table = $wpdb->prefix . 'learnpress_user_items';

    $result = $wpdb->get_var("
        SELECT COUNT(DISTINCT user_id)
        FROM $table
        WHERE item_type = 'lp_course'
    ");

    return $result;
}

// Số khóa học đã hoàn thành
function lp_get_completed_courses() {
    global $wpdb;

    $table = $wpdb->prefix . 'learnpress_user_items';

    $result = $wpdb->get_var("
        SELECT COUNT(*)
        FROM $table
        WHERE status = 'completed'
        AND item_type = 'lp_course'
    ");

    return $result;
}

function lp_stats_dashboard_widget() {
    $courses = lp_get_total_courses();
    $students = lp_get_total_students();
    $completed = lp_get_completed_courses();

    echo "<h3>Thống kê LearnPress</h3>";
    echo "<ul>";
    echo "<li>Tổng khóa học: $courses</li>";
    echo "<li>Tổng học viên: $students</li>";
    echo "<li>Đã hoàn thành: $completed</li>";
    echo "</ul>";
}

function lp_add_dashboard_widget() {
    wp_add_dashboard_widget(
        'lp_stats_widget',
        'LearnPress Statistics',
        'lp_stats_dashboard_widget'
    );
}
add_action('wp_dashboard_setup', 'lp_add_dashboard_widget');


function lp_total_stats_shortcode() {
    $courses = lp_get_total_courses();
    $students = lp_get_total_students();
    $completed = lp_get_completed_courses();

    return "
    <div style='padding:10px; border:1px solid #ccc;'>
        <h3>Thống kê hệ thống</h3>
        <p><b>Tổng khóa học:</b> $courses</p>
        <p><b>Tổng học viên:</b> $students</p>
        <p><b>Đã hoàn thành:</b> $completed</p>
    </div>
    ";
}
add_shortcode('lp_total_stats', 'lp_total_stats_shortcode');