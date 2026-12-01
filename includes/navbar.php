<link rel="stylesheet" href="/Techstore/assets/css/style.css">

<div class="top-navbar">

    <!-- Search Bar -->
    <div class="navbar-search">
        <svg xmlns="http://www.w3.org/2000/svg"
             width="18" height="18"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="2"
             stroke-linecap="round"
             stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <path d="m21 21-4.35-4.35"></path>
        </svg>

        <form action="/Techstore/products/index.php" method="GET" class="navbar-search">

            <input type="text" name="search" placeholder="Search products..." autocomplete="off">
        </form>
    </div>

    <div class="admin-info">

        <!-- Notification -->
        <div class="notification-wrapper">

            <button type="button" class="notification-icon" id="notificationBtn">

                <svg xmlns="http://www.w3.org/2000/svg"
                    width="20"
                    height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                    <path d="M10 21h4"/>
                </svg>

                <span class="notification-badge" id="notificationBadge">!</span>

            </button>

            <div class="notification-panel" id="notificationPanel">

                <div class="notification-header">
                    <h3>Notifications</h3>
                </div>

                <div class="notification-body">
                    <div class="notification-item">
                        <strong>📦 Inventory Alert</strong>
                        <p>Check products with low stock.</p>
                        <a href="/Techstore/index.php">View Dashboard</a>
                    </div>

                    <div class="notification-item">
                        <strong>🛒 Pending Orders</strong>
                        <p>Check orders waiting for confirmation.</p>
                        <a href="/Techstore/orders/index.php">View Orders</a>
                    </div>
                </div>

            </div>

        </div>

        <!-- Admin Profile -->
        <div class="admin-dropdown-wrapper">

            <div class="admin-profile" id="adminProfileBtn">

                <div class="admin-avatar">
                    A
                </div>

                <span class="admin-name">
                    <?php echo htmlspecialchars($_SESSION['username']); ?>
                </span>

                <span class="dropdown-arrow">⌄</span>

            </div>

            <div class="admin-dropdown" id="adminDropdown">

                <a href="#" class="dropdown-item">
                    <span>👤</span>
                    Profile
                </a>

                <a href="/Techstore/logout.php" class="dropdown-item logout-item">
                    <span>↪</span>
                    Logout
                </a>

            </div>

        </div>

    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const profileBtn = document.getElementById("adminProfileBtn");
    const dropdown = document.getElementById("adminDropdown");

    if (profileBtn && dropdown) {

        profileBtn.addEventListener("click", function (e) {
            e.stopPropagation();
            dropdown.classList.toggle("show");
        });

        document.addEventListener("click", function (e) {
            if (!profileBtn.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.remove("show");
            }
        });

    }

});

const notificationBtn = document.getElementById("notificationBtn");
const notificationPanel = document.getElementById("notificationPanel");

if (notificationBtn && notificationPanel) {

    notificationBtn.addEventListener("click", function (e) {
        e.stopPropagation();
        notificationPanel.classList.toggle("show");
    });

    document.addEventListener("click", function (e) {
        if (!notificationPanel.contains(e.target) &&
            !notificationBtn.contains(e.target)) {
            notificationPanel.classList.remove("show");
        }
    });

}

</script>