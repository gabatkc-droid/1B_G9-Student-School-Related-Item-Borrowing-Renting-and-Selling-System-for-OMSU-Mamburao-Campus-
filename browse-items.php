<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

// GET ITEMS FROM DATABASE
$sql = "SELECT * FROM items ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Browse Items | CampusShare</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">

<!-- NAVIGATION -->
<nav class="bg-white border-b p-4">
    <div class="max-w-7xl mx-auto flex flex-wrap justify-between gap-4">

        <h1 class="text-xl font-bold text-blue-700">
            CampusShare
        </h1>

        <div class="flex flex-wrap gap-5 items-center">

            <a href="homepage.html" class="hover:text-blue-700">
                Home
            </a>

            <a href="post-item.php" class="hover:text-blue-700">
                Post Item
            </a>

            <a href="browse-items.php" class="text-blue-700 font-bold">
                Browse Items
            </a>

            <a href="how-it-works.html" class="hover:text-blue-700">
                How It Works
            </a>

        </div>
    </div>
</nav>


<!-- HEADER -->
<section class="bg-blue-600 text-white max-w-5xl mx-auto mt-6 p-6 rounded-lg">

    <h2 class="text-3xl font-bold mb-2">
        Browse School Items
    </h2>

    <p>
        Find school-related items to borrow, rent, or buy.
    </p>

</section>


<!-- MAIN CONTENT -->
<main class="max-w-7xl mx-auto px-6 py-10">

    <!-- SEARCH -->
    <label for="search" class="block mb-2 font-semibold">
        Search for an item
    </label>

    <input
        type="search"
        id="search"
        placeholder="Search calculator, books, uniforms..."
        class="w-full border rounded-lg p-3 mb-8 focus:outline-none focus:ring-2 focus:ring-blue-500"
    >


    <!-- CATEGORY FILTER -->
    <h3 class="font-bold mb-3">
        Item Category
    </h3>

    <div class="flex flex-wrap gap-3 mb-8">

        <button type="button"
            data-category="all"
            class="filter-btn bg-blue-600 text-white px-4 py-2 rounded-lg">
            All Items
        </button>

        <button type="button"
            data-category="borrow"
            class="filter-btn bg-white border px-4 py-2 rounded-lg">
            Borrow
        </button>

        <button type="button"
            data-category="rent"
            class="filter-btn bg-white border px-4 py-2 rounded-lg">
            Rent
        </button>

        <button type="button"
            data-category="sell"
            class="filter-btn bg-white border px-4 py-2 rounded-lg">
            Sell
        </button>

    </div>


    <!-- AVAILABLE ITEMS -->
    <div class="flex justify-between mb-5">

        <h3 class="text-xl font-bold">
            Available Items
        </h3>

        <span id="item-count" class="text-gray-500"></span>

    </div>


    <!-- ITEMS CONTAINER -->
    <div id="item-list"
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        <?php
        if (mysqli_num_rows($result) > 0) {

            while ($item = mysqli_fetch_assoc($result)) {

                $category = strtolower(trim($item['category'] ?? ''));

                $itemName = $item['item_name'] ?? 'Unnamed Item';

                $description = $item['description'] ?? '';

                $condition = $item['item_condition'] ?? 'Not specified';

                $price = (float)($item['price'] ?? 0);

                $image = $item['image'] ?? '';

                $contact = $item['contact'] ?? '';
        ?>

        <!-- ITEM CARD -->
        <div class="item-card bg-white border rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition"
            data-category="<?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?>"
            data-search="<?php echo htmlspecialchars(strtolower($itemName . ' ' . $description), ENT_QUOTES, 'UTF-8'); ?>">

            <!-- ITEM IMAGE -->
            <div class="h-48 bg-blue-50 flex items-center justify-center overflow-hidden">

                <?php if (!empty($image)) { ?>

                    <img
                        src="<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>"
                        class="w-full h-full object-cover"
                        alt="Item image"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                    >

                    <span class="text-6xl hidden">📦</span>

                <?php } else { ?>

                    <span class="text-6xl">📦</span>

                <?php } ?>

            </div>


            <!-- ITEM DETAILS -->
            <div class="p-5">

                <!-- CATEGORY -->
                <span class="text-xs text-blue-700 bg-blue-50 px-3 py-1 rounded-full">

                    <?php echo htmlspecialchars(ucfirst($category), ENT_QUOTES, 'UTF-8'); ?>

                </span>


                <!-- ITEM NAME -->
                <h4 class="text-lg font-bold mt-3">

                    <?php echo htmlspecialchars($itemName, ENT_QUOTES, 'UTF-8'); ?>

                </h4>


                <!-- DESCRIPTION -->
                <p class="text-sm text-gray-500 mt-2">

                    <?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?>

                </p>


                <!-- CONDITION -->
                <p class="text-sm text-gray-600 mt-2">

                    Condition:

                    <?php echo htmlspecialchars($condition, ENT_QUOTES, 'UTF-8'); ?>

                </p>


                <!-- PRICE -->
                <p class="text-purple-700 font-bold mt-3">

                    <?php
                    echo ($price > 0)
                        ? "₱" . number_format($price, 2)
                        : "Free";
                    ?>

                </p>


                <!-- CONTACT OWNER -->
                <button
                    type="button"
                    class="contact-btn w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white rounded-lg py-2.5 transition"

                    data-contact="<?php echo htmlspecialchars($contact, ENT_QUOTES, 'UTF-8'); ?>"
                >

                    Contact Owner

                </button>

            </div>

        </div>

        <?php
            }

        } else {
        ?>

            <p class="text-gray-500 col-span-full text-center py-12">
                No items available yet.
            </p>

        <?php } ?>

    </div>


    <!-- NO SEARCH RESULTS -->
    <p id="no-results"
        class="hidden text-center text-gray-500 py-12">

        No items found. Try another search.

    </p>

</main>


<!-- FOOTER -->
<footer class="bg-white border-t mt-10 p-6 text-center text-gray-500">

    © 2026 CampusShare. Made for students.

</footer>


<!-- JAVASCRIPT -->
<script>

document.addEventListener("DOMContentLoaded", function () {

    const search = document.getElementById("search");

    const buttons = document.querySelectorAll(".filter-btn");

    const cards = document.querySelectorAll(".item-card");

    const count = document.getElementById("item-count");

    const noResults = document.getElementById("no-results");

    let selectedCategory = "all";


    // FILTER ITEMS
    function filterItems() {

        const keyword = search.value.toLowerCase().trim();

        let visible = 0;

        cards.forEach(card => {

            const category = card.dataset.category.toLowerCase();

            const text = (
                card.dataset.search + " " + card.textContent
            ).toLowerCase();

            const categoryMatch =
                selectedCategory === "all" ||
                category === selectedCategory;

            const searchMatch = text.includes(keyword);

            const show = categoryMatch && searchMatch;

            card.classList.toggle("hidden", !show);

            if (show) {
                visible++;
            }

        });


        // ITEM COUNT
        count.textContent =
            visible + (visible === 1 ? " item" : " items");


        // NO RESULTS MESSAGE
        noResults.classList.toggle("hidden", visible !== 0);

    }


    // CATEGORY BUTTONS
    buttons.forEach(button => {

        button.addEventListener("click", function () {

            selectedCategory = this.dataset.category;

            buttons.forEach(btn => {

                btn.classList.remove(
                    "bg-blue-600",
                    "text-white"
                );

                btn.classList.add(
                    "bg-white",
                    "border"
                );

            });


            // ACTIVE BUTTON
            this.classList.add(
                "bg-blue-600",
                "text-white"
            );

            this.classList.remove(
                "bg-white",
                "border"
            );


            // FILTER ITEMS
            filterItems();

        });

    });


    // SEARCH ITEMS
    search.addEventListener("input", filterItems);


    // CONTACT OWNER
    document.querySelectorAll(".contact-btn").forEach(button => {

        button.addEventListener("click", function () {

            const number = this.dataset.contact.trim();

            if (!number) {

                alert("No contact number available for this item.");

                return;

            }

            alert("Owner Contact Number: " + number);

        });

    });


    // SHOW ALL ITEMS BY DEFAULT
    filterItems();

});

</script>

</body>
</html>