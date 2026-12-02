<div class="sidebar">

    <h2 class="sidebar-logo">
        <span class="store-logo-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9h18l-2-6H5L3 9Z"/>
                <path d="M4 9v11h16V9"/>
                <path d="M9 20v-7h6v7"/>
                <path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/>
            </svg>
        </span>
        <span>TechStore</span>
    </h2>

    <?php
    $current_page = basename($_SERVER['PHP_SELF']);
    ?>

    <ul class="sidebar-menu">

        <li>
            <a href="/Techstore/index.php"
               class="<?php echo ($current_page == 'index.php' && strpos($_SERVER['PHP_SELF'], '/products/') === false && strpos($_SERVER['PHP_SELF'], '/customers/') === false && strpos($_SERVER['PHP_SELF'], '/sales/') === false) ? 'active' : ''; ?>">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 10 9-7 9 7"/>
                        <path d="M5 9v11h14V9"/>
                        <path d="M9 20v-6h6v6"/>
                    </svg>
                </span>
                <span>Dashboard</span>
            </a>
        </li>

        <li>
            <a href="/Techstore/products/index.php"
               class="<?php echo (strpos($_SERVER['PHP_SELF'], '/products/') !== false) ? 'active' : ''; ?>">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m21 8-9-5-9 5 9 5 9-5Z"/>
                        <path d="M3 8v8l9 5 9-5V8"/>
                        <path d="M12 13v8"/>
                    </svg>
                </span>
                <span>Products</span>
            </a>
        </li>

        <li>
            <a href="/Techstore/customers/index.php"
               class="<?php echo (strpos($_SERVER['PHP_SELF'], '/customers/') !== false) ? 'active' : ''; ?>">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="10" cy="7" r="4"/>
                        <path d="M20 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </span>
                <span>Customers</span>
            </a>
        </li>

        <li>
            <a href="/Techstore/sales/add.php"
               class="<?php echo ($current_page == 'add.php' && strpos($_SERVER['PHP_SELF'], '/sales/') !== false) ? 'active' : ''; ?>">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"/>
                        <circle cx="20" cy="21" r="1"/>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                    </svg>
                </span>
                <span>Sales</span>
            </a>
        </li>

        <li>
            <a href="/Techstore/sales/index.php"
               class="<?php echo ($current_page == 'index.php' && strpos($_SERVER['PHP_SELF'], '/sales/') !== false) ? 'active' : ''; ?>">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3v18h18"/>
                        <path d="m7 14 4-4 4 4 5-7"/>
                    </svg>
                </span>
                <span>Sales History</span>
            </a>
        </li>

            <li>
                <a href="/Techstore/orders/index.php"
                class="<?php echo (strpos($_SERVER['PHP_SELF'], '/orders/') !== false) ? 'active' : ''; ?>">

                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">

                            <path d="M6 2h12l2 4H4l2-4Z"/>
                            <path d="M4 6v14h16V6"/>
                            <path d="M9 10h6"/>
                            <path d="M9 14h6"/>

                        </svg>
                    </span>

                    <span>Orders</span>
                </a>
            </li>
            <li>
                <a href="/Techstore/register.php"
                class="<?php echo ($current_page == 'register.php') ? 'active' : ''; ?>">

                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">

                            <circle cx="9" cy="8" r="4"/>
                            <path d="M3 21v-2a6 6 0 0 1 12 0v2"/>
                            <path d="M19 8v6"/>
                            <path d="M16 11h6"/>
                        </svg>
                    </span>

                    <span>Create Admin</span>
                </a>
            </li>

            <li>
                <a href="/Techstore/admins.php"
                class="<?php echo ($current_page == 'admins.php') ? 'active' : ''; ?>">

                    <span class="menu-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">

                            <circle cx="9" cy="8" r="4"/>
                            <path d="M3 21v-2a6 6 0 0 1 12 0v2"/>
                            <path d="M19 8v6"/>
                            <path d="M16 11h6"/>
                        </svg>
                    </span>

                    <span>Manage Admins</span>
                </a>
            </li>

        </ul>

    <div class="sidebar-logout">
        <a href="/Techstore/logout.php">
            <span class="menu-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <path d="M16 17l5-5-5-5"/>
                    <path d="M21 12H9"/>
                </svg>
            </span>
            <span>Logout</span>
        </a>
    </div>

</div>