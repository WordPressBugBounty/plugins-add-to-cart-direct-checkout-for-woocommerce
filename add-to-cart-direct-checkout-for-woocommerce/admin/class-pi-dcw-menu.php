<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Pi_Dcw_Menu{

    public $plugin_name;
    public $version;
    public $menu;
    
    function __construct($plugin_name , $version){
        $this->plugin_name = $plugin_name;
        $this->version = $version;
        add_action( 'admin_menu', array($this,'plugin_menu') );
        add_action($this->plugin_name.'_promotion', array($this,'promotion'));
    }

    function plugin_menu(){
        
        $this->menu = add_submenu_page(
            'woocommerce',
            __( 'Direct Checkout', 'pi-dcw' ),
            __( 'Direct Checkout', 'pi-dcw' ),
            'manage_options',
            'pi-dcw',
            array($this, 'menu_option_page'),
            6
        );

        add_action("load-".$this->menu, array($this,"bootstrap_style"));
 
    }

    public function bootstrap_style() {
        wp_enqueue_script( $this->plugin_name."_quick_save", plugin_dir_url( __FILE__ ) . 'js/pisol-quick-save.js', array('jquery'), $this->version, 'all' );
		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/pi-dcw-admin.js', array( 'jquery' ), $this->version, false );
		
        wp_enqueue_style( $this->plugin_name."_admin", plugin_dir_url( __FILE__ ) . 'css/admin.css', array(), $this->version, 'all' );

	}

    function menu_option_page(){
        ?>
        <div class="pisol-container">
            <div class="pisol-header">
                <div id="pisol-header-bar">
                    <a href="https://www.piwebsolution.com/" target="_blank"><img id="pi-logo" class="pisol-img-fluid" src="<?php echo esc_url( plugin_dir_url( __FILE__ ) ); ?>img/pi-web-solution.svg"></a>
                </div>
            </div>
            <div class="pisol-main">
                <div class="pisol-left-sidebar">
                    <div id="pisol-side-menu" class="mb-4 rounded py-3 ">
                        <?php do_action($this->plugin_name.'_tab'); ?>
                    </div>
                    <?php do_action($this->plugin_name.'_promotion'); ?>
                </div>

                <div class="pisol-content">
                    <label for="pi-left-sidebar-controller" class="pi-left-sidebar-closing-circle"><input id="pi-left-sidebar-controller" type="checkbox"/></label>
                    <?php do_action($this->plugin_name.'_tab_content'); ?>
                </div>
            </div>
        </div>
        <?php
        $this->support();
    }

    function promotion(){
        ?>
        <?php if(  !pi_dcw_pro_check() ) : ?>
            <div id="pisol-sidebar-banner" class="pisol-upgrade-banner">
                <div class="pisol-badge">
                    <span class="pisol-badge-icon">⚡</span> PRO
                </div>

                <div class="pisol-rating">
                    <div class="pisol-stars">★★★★★</div>
                    <div class="pisol-rating-text">4.9/5 &middot; 10,000+ stores</div>
                </div>

                <h3 class="pisol-heading">Unlock the Full Power of the plugin</h3>
                <p class="pisol-subheading">Everything you need to boost conversions</p>

                <ul class="pisol-feature-list">
                    <li>Works with Ajax Add to Cart button</li>
                    <li>Amazon-style Buy Now button behavior</li>
                    <li>Set custom redirects per product and variation</li>
                    <li>Product-level override for redirect rules</li>
                    <li>Disable redirect for specific products</li>
                    <li>Enable redirect only for selected products</li>
                    <li>Set different redirect pages per product</li>
                    <li>Customize Buy Now button label</li>
                    <li>Reposition Buy Now / Quick Purchase button</li>
                    <li>Auto-remove other cart items when using Buy Now</li>
                    <li>Change redirect page for Buy Now / Quick Purchase</li>
                </ul>

                <details class="pisol-more-features">
                <summary>Show more..</summary>
                <ul class="pisol-feature-list pisol-feature-list-extra">
                    <li>Disable Buy Now button per product</li>
                    <li>Customize size and color of Quick View popup</li>
                    <li>Disable "Ship to a different address?" option</li>
                    <li>Remove fields from billing address</li>
                    <li>Remove fields from shipping address</li>
                    <li>Set any page as order success page</li>
                    <li>Set unique success page per product</li>
                </ul>
                </details>

                <div class="pisol-price-row">
                    <span class="pisol-price"><?php echo esc_html(PI_DCW_PRICE); ?></span>
                    <span class="pisol-price-note">only</span>
                </div>

                <a href="<?php echo esc_url( PI_DCW_PRODUCT_PAGE_URL ); ?>" target="_blank" class="pisol-cta-btn">
                    Unlock Pro Now
                    <span class="pisol-cta-arrow">→</span>
                </a>
            </div>
        <?php endif; ?>
        <?php
    }

    function isWeekend() {
        return (wp_date('N', strtotime(wp_date('Y/m/d'))) >= 6);
    }

    function support(){
        $website_url = home_url();
        $plugin_name = $this->plugin_name;
        ?>
        <form action="https://www.piwebsolution.com/quick-support/" method="post" target="_blank" style="display:inline; position:fixed; bottom:30px; right:35px; z-index:9999;" >
            <input type="hidden" name="website_url" value="<?php echo esc_attr( $website_url ); ?>">
            <input type="hidden" name="plugin_name" value="<?php echo esc_attr( $plugin_name ); ?>">
            <button type="submit" style="background:none;border:none;cursor:pointer;padding:0;">
                <img src="<?php echo esc_url( plugin_dir_url( __FILE__ ) ); ?>img/chat.png" 
                    alt="Live Support" title="Quick Support" style="width:60px;height:60px;">
            </button>
        </form>
        <?php
    }

}