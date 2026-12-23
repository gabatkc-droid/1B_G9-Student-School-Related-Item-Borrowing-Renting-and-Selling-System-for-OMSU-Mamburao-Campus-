<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Your Item - CampusShare</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">

<nav class="bg-white border-b p-4">
    <div class="max-w-5xl mx-auto flex justify-between items-center">
        <h1 class="text-xl font-bold text-blue-700">CampusShare</h1>
        <a href="browse-items.php" class="text-blue-600 font-semibold">
            Browse Items
        </a>
    </div>
</nav>

<main class="max-w-2xl mx-auto px-5 py-10">

<div class="bg-white rounded-xl shadow-sm border p-6">

      <h2 class="text-4xl font-bold text-blue-700 text-center mb-6">
           Post Your Item
     </h2>
    
    <p class="text-gray-500 mb-6">
        Share your school-related items with other students.
    </p>

    <form action="post-item.php" method="POST"
      class="bg-blue-50 p-8 rounded-xl shadow-lg border border-blue-300">


        <label class="block font-medium mb-2">Item Name</label>
        <input type="text"
               name="item_name"
               placeholder="e.g. Scientific Calculator"
               required
               class="w-full border rounded-lg p-3 mb-5">

        <label class="block font-medium mb-2">Description</label>
        <textarea name="description"
                  placeholder="Describe your item..."
                  required
                  class="w-full border rounded-lg p-3 mb-5"
                  rows="4"></textarea>

        <label class="block font-medium mb-2">Category</label>
        <select name="category"
                required
                class="w-full border rounded-lg p-3 mb-5">

            <option value="borrow">Borrow</option>
            <option value="rent">Rent</option>
            <option value="sell">Sell</option>

        </select>

        <label class="block font-medium mb-2">Price (₱)</label>
        <input type="number"
               name="price"
               min="0"
               step="0.01"
               placeholder="Enter 0 if free"
               required
               class="w-full border rounded-lg p-3 mb-5">

        <label class="block font-medium mb-2">Contact Information</label>
        <input type="text"
               name="contact"
               placeholder="Email or phone number"
               required
               class="w-full border rounded-lg p-3 mb-5">

        <label class="block font-medium mb-2">Item Picture</label>
        <input type="file"
               name="image"
               accept="image/*"
               class="w-full border rounded-lg p-3 mb-6">

        <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg p-3">
            Post Item
        </button>

    </form>

    <p id="message" class="text-center mt-4 text-sm"></p>

</div>

</main>

</body>
</html>