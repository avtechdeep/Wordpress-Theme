<?php 
/*
*Plugin Namessss: Custom Plugin All in One
*Description: My 2nd Custom Plugin to explain the Custom Operations 
*Version: 2.0
*Author: Deep Vaishnav 2nd Plugin
*Author URI: http//:avtechnologies.com/
*/

//plugin activation time table creating

function table_creators() 
{
    global $wpdb;
    $charset_collate = $wpdb->get_charset_collate();
    $table_name = $wpdb->prefix . 'student';
  
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        $sql = "
            CREATE TABLE $table_name (
                id mediumint(11) NOT NULL AUTO_INCREMENT,
                name varchar(200) NOT NULL,
                PRIMARY KEY (id)
            ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
}
register_activation_hook(__FILE__, 'table_creators');



//Plugin deactivation time table delete and we can this also for uninstall/delete this plugin
//register_deactivation_hook(__FILE__, 'table_del');
register_uninstall_hook(__FILE__, 'table_del');
function table_del()
{
   global $wpdb;
   $table_name = $wpdb->prefix. 'student';

   $wpdb->query("DROP TABLE IF EXISTS $table_name");
}

//Plugin Activation time pages created according to developer ->Deep AV Technologies and in content ->Dummy Text
function create_page()
{
    $page = [];
    $page['post_title'] = 'Deep AV Technologies';
    $page['post_content'] = 'Dummy Text';
    $page['post_status'] = 'publish';
    $page['post_slug'] = 'deep_avtechnologies';
    $page['post_type'] = 'page';

    $page_id = wp_insert_post($page);

    if(get_option('custom_plugin_page_id') ===false)
    {
        add_option('custom_plugin_page_id',$page_id);
    }else
    {
        update_option('custom_plugin_page_id',$page_id);
    }


}
register_activation_hook(__FILE__, 'create_page');

//Plugin deActivation time pages deleted 

function page_del()
{
    $page_id = get_option('custom_plugin_page_id');
    if(!empty($page_id))
    {
        wp_delete_post($page_id, force_delete:true);
    }
}
register_deactivation_hook(__FILE__, 'page_del');

//enqueue style/scripts
function add_plugin_scripts(){
wp_enqueue_style('plugin-style',plugins_url('/css/style.css',__FILE__));
wp_enqueue_script('plugin-scripts',plugins_url('/js/scripts.js',__FILE__),array('jquery'),true); //true= footer and false= header
//use on another subfolder dir path use dir dirname(__FILE__)) function->wp_enqueue_style('plugin-style',plugins_url('/css/style.css',dirname(__FILE__)));
}
add_action('admin_enqueue_scripts', 'add_plugin_scripts');


//add Menu and Submenu in submenu without parent menu slug not visible submenu
function add_menu()
{
     add_menu_page('Custom Menu','Custom Menu', 'manage_options', 'custom-plugin', 'my_menu_callback_function',
    'dashicons-welcome-view-site','21');
    //Note add submenu me main menu ka slug nai pass krenge tho submenu nai aayega
    add_submenu_page('custom-plugin','All Page','All Page', 'manage_options', 'custom-plugin', 'my_menu_callback_function');
    add_submenu_page('custom-plugin','Add New','Add New', 'manage_options', 'add-new', 'add_submenu_callback_function');

}

add_action('admin_menu', 'add_menu');



//CURD Operations by $wpdb->prepare function and simple way se bhi
function my_menu_callback_function()
{
    global $wpdb; // Access the global $wpdb object

    // Insert data into the table "av_student"
    /*$wpdb->insert(
        "av_student",
        array(
            'name' => 'Jeet',
            'email' => 'jeet@gmail.com',
        )
    );

    // Check if the insertion was successful
    if ($wpdb->insert_id)
        echo "Data Inserted"; // If successful, echo "Data Inserted";
    */

    // Updated data into the table "av_student"
    /*$wpdb->update(
        "av_student",
        array(
            'name' => 'Jeet Vaishnav',
            'email' => 'jeet@gmail.com',
        ),
        array(
            'id'=>1
        )
        );
        echo "Data Updated";
     */
     //query se Update data
     // $wpdb->query($wpdb->prepare("UPDATE av_student set name='%s' where id='%d' ",'jeet', 1));
    
     // Delete data into the table "av_student"
     /*$wpdb->delete(
     "av_student",
     array(
        'id'=>2
    )
    );
    echo "Data Deleted";
    */
    //query se delete data
   // $wpdb->query($wpdb->prepare("DELETE FROM av_student where id='%d',1"));

   //Get data and show Select  i)get_var ii)get_row iii)get_results
   //get_row for use data in array formate ->print_r($name)
   $name = $wpdb->get_var($wpdb->prepare("SELECT name FROM av_student where id=%d",1));

   echo $name;
}
}