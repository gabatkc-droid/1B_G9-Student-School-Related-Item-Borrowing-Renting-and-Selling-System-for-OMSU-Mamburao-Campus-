<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>How It Works | CampusShare</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        yellow: {
                            600: '#ca8a04',
                            700: '#a16207'
                        }
                    }
                }
            }
        };
    </script>
</head>

<body class="bg-gray-50 text-gray-800">

    <!-- NAVIGATION -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4
                    flex flex-col sm:flex-row
                    justify-between items-center gap-4">

            <a href="homepage.html"
               class="flex items-center gap-3">

                <img
                    src="Screenshot_2026-10-15_233202-removebg-preview.png"
                    alt="CampusShare Logo"
                    class="h-12 w-12 object-contain"
                >

                <span class="text-2xl font-bold text-gray-700">
                    School-Related Item System
                </span>
            </a>

            <!-- NAVIGATION LINKS -->
            <div class="flex flex-wrap justify-center items-center gap-5
                        text-sm font-medium">

                <a href="homepage.html"
                   class="text-gray-600 hover:text-blue-800">
                    Home
                </a>

                <a href="browse-items.php"
                   class="text-gray-600 hover:text-blue-800">
                    Browse Items
                </a>

                <a href="how-it-works.html"
                   class="text-blue-700 font-bold border-b-2 border-blue-600 pb-1">
                    How It Works
                </a>

                <a href="login.html"
                   class="bg-blue-600 hover:bg-blue-700 text-white
                          px-4 py-2 rounded-lg font-medium">
                    Log Out
                </a>

            </div>
        </div>
    </nav>


    <!-- PAGE INTRODUCTION -->
    <section class="bg-blue-50">
        <div class="max-w-5xl mx-auto px-6 py-16 text-center">

            <p class="text-blue-700 font-semibold mb-3">
                SIMPLE, CONVENIENT, AND STUDENT-FRIENDLY
            </p>

            <h1 class="text-3xl md:text-5xl font-bold mb-5">
                How Does CampusShare Work?
            </h1>

            <p class="text-gray-600 text-base md:text-lg
                      max-w-3xl mx-auto leading-relaxed">
                School-Related Item System helps students find school-related items
                available for borrowing, renting, or selling.
                Instead of searching through scattered posts in
                Messenger groups, students can use one website to
                browse available items and connect with their owners.
            </p>

            <a href="browse-items.php"
               class="inline-block mt-8 bg-blue-600
                      hover:bg-blue-700 text-white
                      font-semibold px-6 py-3 rounded-lg">
                Browse Items
            </a>

        </div>
    </section>


    <!-- FOUR SIMPLE STEPS -->
    <section class="max-w-6xl mx-auto px-6 py-16">

        <div class="text-center mb-12">
            <h2 class="text-2xl md:text-3xl font-bold mb-3">
                Four Simple Steps
            </h2>

            <p class="text-gray-600">
                Follow these steps to find or share school-related items.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2
                    lg:grid-cols-4 gap-6">

            <!-- STEP 1 -->
            <div class="bg-white rounded-xl shadow-sm
                        border border-gray-200 p-6">

                <div class="w-12 h-12 rounded-full bg-blue-100
                            text-blue-700 flex items-center
                            justify-center text-xl font-bold mb-5">
                    1
                </div>

                <h3 class="text-lg font-bold mb-3">
                    Browse Items
                </h3>

                <p class="text-gray-600 text-sm leading-relaxed">
                    Open the Browse Items page to see school supplies,
                    books, calculators, uniforms, and other items
                    listed by students.
                </p>
            </div>

            <!-- STEP 2 -->
            <div class="bg-white rounded-xl shadow-sm
                        border border-gray-200 p-6">

                <div class="w-12 h-12 rounded-full bg-blue-100
                            text-blue-700 flex items-center
                            justify-center text-xl font-bold mb-5">
                    2
                </div>

                <h3 class="text-lg font-bold mb-3">
                    Choose an Item
                </h3>

                <p class="text-gray-600 text-sm leading-relaxed">
                    Find an item that suits your needs. Check its
                    description, price if applicable, and whether
                    it is available for borrowing, renting, or selling.
                </p>
            </div>

            <!-- STEP 3 -->
            <div class="bg-white rounded-xl shadow-sm
                        border border-gray-200 p-6">

                <div class="w-12 h-12 rounded-full bg-blue-100
                            text-blue-700 flex items-center
                            justify-center text-xl font-bold mb-5">
                    3
                </div>

                <h3 class="text-lg font-bold mb-3">
                    Contact the Owner
                </h3>

                <p class="text-gray-600 text-sm leading-relaxed">
                    Use the contact information provided in the
                    listing to ask about availability, price,
                    borrowing duration, or other details.
                </p>
            </div>

            <!-- STEP 4 -->
            <div class="bg-white rounded-xl shadow-sm
                        border border-gray-200 p-6">

                <div class="w-12 h-12 rounded-full bg-blue-100
                            text-blue-700 flex items-center
                            justify-center text-xl font-bold mb-5">
                    4
                </div>

                <h3 class="text-lg font-bold mb-3">
                    Arrange the Exchange
                </h3>

                <p class="text-gray-600 text-sm leading-relaxed">
                    Agree with the owner on the meeting place,
                    schedule, payment if needed, and return date
                    for borrowed or rented items.
                </p>
            </div>

        </div>
    </section>


    <!-- LISTING ITEMS -->
    <section class="bg-white border-y border-gray-200">
        <div class="max-w-6xl mx-auto px-6 py-16">

            <div class="text-center mb-10">
                <h2 class="text-2xl md:text-3xl font-bold mb-3">
                    Want to Share Your Items?
                </h2>

                <p class="text-gray-600 max-w-2xl mx-auto">
                    Students who have extra school supplies or items
                    they no longer need can make them available to
                    other students.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- BORROW -->
                <div class="bg-gray-50 rounded-xl p-6 text-center
                            border border-gray-200">

                    <div class="text-4xl mb-4">📚</div>

                    <h3 class="text-lg font-bold mb-3">
                        Borrow
                    </h3>

                    <p class="text-sm text-gray-600 leading-relaxed">
                        Make an item available for temporary use.
                        The borrower and owner should agree on
                        when the item will be returned.
                    </p>
                </div>

                <!-- RENT -->
                <div class="bg-gray-50 rounded-xl p-6 text-center
                            border border-gray-200">

                    <div class="text-4xl mb-4">💰</div>

                    <h3 class="text-lg font-bold mb-3">
                        Rent
                    </h3>

                    <p class="text-sm text-gray-600 leading-relaxed">
                        Offer an item for use in exchange for an
                        agreed rental fee and duration.
                    </p>
                </div>

                <!-- SELL -->
                <div class="bg-gray-50 rounded-xl p-6 text-center
                            border border-gray-200">

                    <div class="text-4xl mb-4">🛍️</div>

                    <h3 class="text-lg font-bold mb-3">
                        Sell
                    </h3>

                    <p class="text-sm text-gray-600 leading-relaxed">
                        List an item for sale and indicate its
                        price so interested students can contact you.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <!-- IMPORTANT REMINDERS -->
    <section class="max-w-5xl mx-auto px-6 py-16">

        <div class="bg-blue-50 border border-blue-200
                    rounded-xl p-6 md:p-8">

            <h2 class="text-xl font-bold text-blue-800 mb-4">
                Important Reminders
            </h2>

            <ul class="list-disc pl-5 space-y-3
                       text-gray-700 text-sm leading-relaxed">

                <li>
                    Check the item's condition and availability
                    before making an agreement.
                </li>

                <li>
                    Agree on the price, meeting place, schedule,
                    and other conditions before exchanging an item.
                </li>

                <li>
                    Meet in a safe, public location when exchanging
                    items in person.
                </li>

                <li>
                    Keep personal information private and avoid
                    sending money before verifying the details
                    of the transaction.
                </li>

                <li>
                    CampusShare helps students find listings and
                    connect with item owners. Students are responsible
                    for agreeing on and completing their exchanges.
                </li>

            </ul>
        </div>
    </section>


    <!-- FINAL CALL TO ACTION -->
    <section class="bg-blue-600">
        <div class="max-w-5xl mx-auto px-6 py-14 text-center">

            <h2 class="text-2xl md:text-3xl font-bold
                       text-white mb-4">
                Ready to Find What You Need?
            </h2>

            <p class="text-blue-50 mb-7">
                Explore available school-related items with CampusShare.
            </p>

            <a href="browse-items.php"
               class="inline-block bg-white text-blue-700
                      hover:bg-blue-50 font-semibold
                      px-6 py-3 rounded-lg">
                Explore Items
            </a>

        </div>
    </section>


    <!-- FOOTER -->
    <footer class="bg-gray-900 text-gray-300">
        <div class="max-w-7xl mx-auto px-6 py-8
                    flex flex-col sm:flex-row
                    justify-between items-center gap-4">

            <p class="text-sm">
                &copy; 2026 CampusShare. All rights reserved.
            </p>

            <div class="flex gap-5 text-sm">

                <a href="homepage.html"
                   class="hover:text-blue-400">
                    Home
                </a>

                <a href="browse-items.php"
                   class="hover:text-blue-400">
                    Browse Items
                </a>

                <a href="how-it-works.html"
                   class="hover:text-blue-400">
                    How It Works
                </a>

            </div>
        </div>
    </footer>

</body>
</html>
