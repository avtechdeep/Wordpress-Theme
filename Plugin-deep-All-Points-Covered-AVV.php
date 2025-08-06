==>>All Basics covered -->Main videos of 3.9 hours 20 videos but used only 11 videos
i).//For dir file protection for security purpose  1st load index.php wordpress file ->/wp-blog-header.php then ->/wp-load.php file
if(!defined('ABSPATH')){
die("You Can't Access This File Directly");
}  //go on wp-blog-header: ->wp-load.php for ABSPATH
//use in one line
//defined('ABSPATH') || die("You Can't Access This File Directly"); //use for security

2)//register_activation_hook in need 2 parameters ->1st file directory path and 2nd is function name use in add_action 
register_activation_hook(__FILE__, 'create_page');
register_deactivation_hook(__FILE__, 'pwspk_register_deactivation_hook');
register_uninstall_hook(__FILE__, 'pwspk_register_uninstall_hook');

3)//Add Title in activate plugin time ->add_option table in updateTitle added and on deactivation plugin delete title from option table
//check add_option by url in admin http://localhost/avtech_plugin.in/wp-admin/options.php  -->updateTitle

function pwspk_register_activation_hook(){
    add_option('updateTitle', 'Yout Title is Hacked');
}
function pwspk_register_deactivation_hook(){
    delete_option('updateTitle');
}

4)//Action Hooks
do_action(); //We use it to create our own hooks
add_action(); //we use it to perform actions on do_action()
remove_action(); //we use it to remove an action
has_action(); //Conditional statment 

//Filter Hooks
apply_filters();
add_filter();
remove_filter();
has_filter();
//filters example  This filter by every pages title changed with  ->Your Titles are Hacked!!
add_filter("the_title", 'pwspk_the_title');
function pwspk_the_title()
{
    return "Your Titles are Hacked!!";
}

5)//Use short code simple and with arguments 
add_action('init','pwspk_init');
function pwspk_init()
{
    add_shortcode('test', 'pwspk_my_shortcode');
}

function pwspk_my_shortcode($atts)
{
    //return "Hello World!"; For Simple Msg
    return $atts['message']; //Use for argument use with shorcode like page editor->[test message="Hello, How are You?"]
}

6)
//use static resource in wordpress ->plugin_dir_url
a)plugin_dir_path ->//use php dir file inc/shortcode.php or inc/fucn.inc.php file ->use php file for 
//echo plugin_dir_path(__FILE__); ->Provide c:xammp full url ->C:\xampp\htdocs\avtech_plugin.in\wp-content\plugins\pwspk-plugin-dev/
b)plugin_dir_url ->//use static resources in wordpress like ->css,js,include,assest
//echo plugin_dir_url(__FILE__); ->provide current domain url ->http://localhost/avtech_plugin.in/wp-content/plugins/pwspk-plugin-dev/
//use for include
include plugin_dir_path(__FILE__)."inc/shortcode.php";
include plugin_dir_path(__FILE__)."inc/metaboxes.php";
7)//Add Menu and submenu
add_action('admin_menu', 'pwspk_plugin_menu');
function pwspk_plugin_menu()
{
   add_menu_page('Pwspk Options','Pwspk Options', 'manage_options', 'pwspk-plugin', 'pwspk_menu_options_function',
   'dashicons-welcome-view-site','21');
    add_submenu_page('pwspk-plugin','PWSPAK Settings','PWSPAK Settings','manage_options', 'pwspk-settings','pwspk_settings_func');
    add_submenu_page('pwspk-plugin','PWSPAK Layout','PWSPAK Layout','manage_options', 'pwspk-layout','pwspk_layout_func');
}
function pwspk_menu_options_function()
{
    echo "<h1>Pwsk Options menu</h1>";
}
function pwspk_settings_func()
{
    echo "<h1>Pwsk Settings menu</h1>";
}
function pwspk_layout_func()
{
    echo "<h1>Pwsk Layout menu</h1>";
}


Advancesssss ========================>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
8)//Create custom meta box add like =>Added selected dropdown value boxes->Yoast plugin
//4 argument mendatroy -->add_meta_box($id,$title,$callback,$screen = null);
add_action('admin_init', function()
{
    add_meta_box('_mycustommetabox', 'My Custom MetaBox', 'pwspk_custom_metabox', ['post', 'page']);
});

function pwspk_custom_metabox($post)
{
    $_mymetabox = get_post_meta($post->ID, '_mymetabox', true) ? get_post_meta($post->ID, '_mymetabox', true): '';
    $_myselectbox = get_post_meta($post->ID, '_myselectbox', true) ? get_post_meta($post->ID, '_myselectbox', true): '';
    ?>
    <input type="text" id="" name="_mymetabox" class="" value="<?php echo $_mymetabox; ?>" />
    <br>
    //use selected condition with php
    <select name="_selectbox" id="">
        <option value="1" <?php echo $_myselectbox == 1 ? 'selected': '' ?>>One</option>
        <option value="2" <?php echo $_myselectbox == 2 ? 'selected': '' ?>>Two</option>
        <option value="3" <?php echo $_myselectbox == 3 ? 'selected': '' ?>>Three</option>
</select>   
    <?php
}
add_action('save_post', 'pwspk_save_post');
function pwspk_save_post($post_id)
{
   if(array_key_exists('_mymetabox', $_POST) && array_key_exists('_selectbox', $_POST)){
    update_post_meta($post_id, '_mymetabox', $_POST['_mymetabox']);
    update_post_meta($post_id, '_myselectbox', $_POST['_selectbox']);
   }
}


9)Add Custom Post Type ->Created custom post option in sidebar and we can add posix_times
add_action('init', 'pwspk_news_post');
function pwspk_news_post()
{
    register_post_type('news',array(
        'label' =>'Global News',
        'labels' =>array(), //use all item of featured image and search,items-list,all-items ,search options etc.
        'public' =>true,
        'discription' => 'Test Custom Post Type For News',
        'supports' =>['title','editor', 'comments', 'custom-fields', 'thumbnail'],
    ));
}


10)Create Custom texonomy ->category/tags

register_taxonomy('news-categories',['news'], array(
    'labels' =>array(
    'name' =>_x('News Categories', 'taxonomy general name'),

),
'hierarchical' =>true,
'public' =>true, 
));

================>>>>>>>>>>>>>>>>>>>>>>>>12 Videos Deep Main Points Plugin activation time  table creation & Page Creation &



11)//plugin activation time table creating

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



12)//Plugin deactivation time table delete and we can this also for uninstall/delete this plugin
//register_deactivation_hook(__FILE__, 'table_del');
register_uninstall_hook(__FILE__, 'table_del');
function table_del()
{
   global $wpdb;
   $table_name = $wpdb->prefix. 'student';

   $wpdb->query("DROP TABLE IF EXISTS $table_name");
}

13)//Plugin Activation time pages created according to developer ->Deep AV Technologies and in content ->Dummy Text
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

14)//Plugin deActivation time pages deleted 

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


15)//add Menu and Submenu in submenu without parent menu slug not visible submenu
function add_menu()
{
     add_menu_page('Custom Menu','Custom Menu', 'manage_options', 'custom-plugin', 'my_menu_callback_function',
    'dashicons-welcome-view-site','21');
    //Note add submenu me main menu ka slug nai pass krenge tho submenu nai aayega
    add_submenu_page('custom-plugin','All Page','All Page', 'manage_options', 'custom-plugin', 'my_menu_callback_function');
    add_submenu_page('custom-plugin','Add New','Add New', 'manage_options', 'add-new', 'add_submenu_callback_function');

}

add_action('admin_menu', 'add_menu');



16)//CURD Operations by $wpdb->prepare function and simple way se bhi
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



==========>>>>>>>>>>>>>Plugin Curd Application Points 
17)//Plugin activation time table created
register_activation_hook( file:__FILE__, callback: 'table_creator');

function table_creator()    
{
    global $wpdb;
    $charset_collate = $wpdb->get_charset_collate();
    $table_name = $wpdb->prefix.'ems';
    $sql = "DROP TABLE IF EXISTS $table_name;
            CREATE TABLE $table_name(
            id mediumint(11) NOT NULL AUTO_INCREMENT,
            emp_id varchar(50) NOT NULL,
            emp_name varchar(250) NOT NULL,
            emp_email varchar(250) NOT NULL,
            emp_dept varchar(250) NOT NULL,
            PRIMARY KEY id(id)
            )$charset_collate;";
    require_once(ABSPATH. 'wp-admin/includes/upgrade.php');
    dbDelta($sql);

}

add_action('admin_menu', 'da_display_av_menu');


18)//Add main menu and submenus  Note: Without parent menu slug submenu not visible
function da_display_av_menu()
{
    //add_menu_page(page_title: 'EMS', menu_title: 'EMS', capability: 'manage_options', menu_slug: 'emp-list', function: 'da_ems_list_callback');
    add_menu_page('EMS', 'AVEMS', 'manage_options', 'emp-list', 'da_ems_list_callback');
    //add_submenu_page(parent_slug: 'emp-list', page_title: 'EMS List', menu_title: 'AVEMS List', capability: 'manage_options', menu_slug: 'emp-list', function: 'da_ems_list_callback');
    add_submenu_page('emp-list', 'EMS List', 'AVEMS List', 'manage_options', 'emp-list', 'da_ems_list_callback');
    //add_submenu_page(parent_slug: 'emp-list', page_title: 'Add EMS', menu_title: 'Add  Employee', capability: 'manage_options',menu_slug: 'add-emp', function: 'da_ems_add_callback');
    add_submenu_page('emp-list', 'Add EMS', 'Add Employee', 'manage_options', 'add-emp', 'da_ems_add_callback');
    //if we need slug update-emp but not visible on submenu to parent_slu: 'null' kr do
   add_submenu_page('null', 'Update EMS', 'Update Employee', 'manage_options', 'update-emp', 'da_ems_update_callback');
   add_submenu_page('null', 'Delete EMS', 'Delete Employee', 'manage_options', 'delete-emp', 'da_ems_delete_callback');
   //add submenu for shortocde
   add_submenu_page('emp-list', 'Employee List Shortcode', 'Employee List Shortcode', 'manage_options', 'emp-shortcode', 'da_ems_shortcode_callback');
}  


 19)//add function for shortcode
function da_ems_shortcode_callback()
{?>
  <p><label>Shortcode</label></p>
  <input type="text" value="[employee_list]">
<?php
}


20)//add - Insert data function
function da_ems_add_callback()
{
    global $wpdb;
    $table_name = $wpdb->prefix.'ems';
    $msg = '';
    if(isset($_REQUEST['submit']))
    {
        $wpdb->insert($table_name, [
        'emp_id' =>$_REQUEST['emp_id'],
        'emp_name' =>$_REQUEST['emp_name'],
        'emp_email' =>$_REQUEST['emp_email'],
        'emp_dept' =>$_REQUEST['emp_dept']
        ]);
        if($wpdb->insert_id>0)
       {
        $msg = "Saved Succefully";
       }
       else
       { 
        $msg = "Failed to save data";
       }
    }
    
    ?>
    <h4><?php echo $msg; ?></h4>
    <form method="post">
        <p>
            <lable>Emp Id</lable>
            <input type="text" name="emp_id" placeholder="Enter ID" required>
       </p>
       <p>
            <lable>Name</lable>
            <input type="text" name="emp_name" placeholder="Enter Name" required>
       </p>
       <p>
            <lable>Email</lable>
            <input type="email" name="emp_email" placeholder="Enter Email" required>
       </p>
       <p>
            <lable>Department</lable>
            <input type="text" name="emp_dept" placeholder="Enter Department" required>
       </p>
        <p>
            <button type="submit" name="submit">Submit</button>
        </p>
</form>
    <?php

}

add_shortcode('employee_list', 'da_ems_list_callback');


21)//Get data and show on employees list on show
function da_ems_list_callback()
{
    global $wpdb;
   $table_name = $wpdb->prefix . 'ems';
   $employees_list = $wpdb->get_results(
    $wpdb->prepare(
        "SELECT * FROM $table_name"
    ),
    ARRAY_A
);

22)//print_r($employees_list);
if(count($employees_list)>0):?>

 <div style="margin-top:40px;">
    <table border="1" cellpadding="10">
        <tr>
            <th>S.No.</th>
            <th>Emp ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Department</th>
            <?php if(is_admin()):?>
            <th>Action</th>
            <?php endif;?>
        </tr>
        <?php $i=1;
        foreach($employees_list as $index =>$employee):?>
        <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo $employee['emp_id']; ?></td>
            <td><?php echo $employee['emp_name']; ?></td>
            <td><?php echo $employee['emp_email']; ?></td>
            <td><?php echo $employee['emp_dept']; ?></td>
            <?php if(is_admin()):?>
            <td>
            <a href="admin.php?page=update-emp&id=<?php echo $employee['id']; ?>">Edit</a>
            <a href="admin.php?page=delete-emp&id=<?php echo $employee['id']; ?>">Delete</a>
            </td>
            <?php endif;?>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php
else:
   echo "<h2>Employee Record Not Found!</h2>";

endif;
}

23)//Update data operations
function da_ems_update_callback()
{
    global $wpdb;
    $table_name = $wpdb->prefix.'ems';
    $msg = '';
    $id = isset($_REQUEST['id'])? intval($_REQUEST['id']):"";
    if(isset($_REQUEST['update']))
    {
        
        if(!empty($id)){
        $wpdb->update($table_name, [
        'emp_id' =>$_REQUEST['emp_id'],
        'emp_name' =>$_REQUEST['emp_name'],
        'emp_email' =>$_REQUEST['emp_email'],
        'emp_dept' =>$_REQUEST['emp_dept']
        ],
    [
        "id" =>$id
    ]);
         $msg = "Data Updated !!";
    }
}
    
    $employee_details = $wpdb->get_row(
     $wpdb->prepare(
                    "SELECT * FROM $table_name where id= %d",$id
                   ),
    ARRAY_A
   );
?>
    <h4><?php echo $msg; ?></h4>
    <form method="post">
        <p>
            <lable>Emp Id</lable>
            <input type="text" name="emp_id" placeholder="Enter ID" value="<?php echo $employee_details['emp_id']; ?>" required>
       </p>
       <p>
            <lable>Name</lable>
            <input type="text" name="emp_name" placeholder="Enter Name" value="<?php echo $employee_details['emp_name']; ?>" required>
       </p>
       <p>
            <lable>Email</lable>
            <input type="email" name="emp_email" placeholder="Enter Email" value="<?php echo $employee_details['emp_email']; ?>" required>
       </p>
       <p>
            <lable>Department</lable>
            <input type="text" name="emp_dept" placeholder="Enter Department" value="<?php echo $employee_details['emp_dept']; ?>" required>
       </p>
        <p>
            <button type="submit" name="update">Update</button>
        </p>
</form>
    <?php

}


24)//Delete Data Operations
function da_ems_delete_callback()
{
    global $wpdb;
    $table_name = $wpdb->prefix.'ems';
    $id = isset($_REQUEST['id'])? intval($_REQUEST['id']):"";
     if(isset($_REQUEST['delete']))
     {
        if($_REQUEST['conf']=='Yes')
        {
            $row_exits = $wpdb->get_row(
                $wpdb->prepare(
                    "SELECT * FROM $table_name where id=%d", $id 
                ),ARRAY_A
            );
            if(count($row_exits)>0)
            {
                $wpdb->delete($table_name,
                array('id' =>$id));
            }
        }
        ?>
        <script>
            location.href= "<?php echo site_url(); ?>/wp-admin/admin.php?page=emp-list"
            </script>
        <?php
     }
    ?>
  <form method="post">
  <p>
        <label>Are You Want Delete? <?php echo $id; ?></label> <br>
        <input type="radio" name="conf" value="Yes">Yes
        <input type="radio" name="conf" value="No" Checked>No
</p>
<p>
<button type="submit" name="delete">Delete</button>
<input type="hidden" name="id" value="<?php echo $id; ?>">
</p>
</form>

    <?php 

}




==============>>>>>>>>>>>>>>>>End Curd Plugin Opertaion

11)ob_start();
12)ob_get_clean();

13)wpdb->prepare();
14)plugin_dir_path(); //use php dirfile like inc/shortcode.php file
15)plugin_dir_url(); //use for css/js include/access

16)wp_localize_script() //use for ajax include
wp_enqueue_style() //use for Style css include
wp_enqueue_script()// use for js include

wp_remote_get() //Use for 3rd party API

17)dbDelta();
18)Wordpress Security for ==>Disable xmlrpc.php file