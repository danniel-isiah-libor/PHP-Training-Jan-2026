<div class="max bg-white rounded-lg shadow-md p-6">
    <form action="../controllers/create-post.php" method="POST" enctype="multipart/form-data" class="space-y-6">
        <!-- Title Field -->
        <div>
            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                Title <span class="text-red-500">*</span>
            </label>
            <input
                type="text"
                id="title"
                name="title"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                placeholder="Enter post title">
        </div>
        <p>
            <?php
            if (isset($errors['title'])) {
                echo '<span class="text-sm text-red-500">' . $errors['title'] . '</span>';
            }
            ?>
        </p>

        <!-- Body Field -->
        <div>
            <label for="body" class="block text-sm font-medium text-gray-700 mb-2">
                Body <span class="text-red-500">*</span>
            </label>
            <textarea
                id="body"
                name="body"
                rows="6"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition resize-vertical"
                placeholder="Write your post content here..."></textarea>
        </div>
        <p>
            <?php
            if (isset($errors['body'])) {
                echo '<span class="text-sm text-red-500">' . $errors['body'] . '</span>';
            }
            ?>
        </p>

        <!-- Image Upload Field -->
        <div>
            <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                Image
            </label>
            <div class="flex items-center space-x-4">
                <label class="flex-1">
                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/*"
                        class="hidden"
                        onchange="updateFileName(this)">
                    <div class="flex items-center justify-center w-full px-4 py-2 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:border-indigo-500 transition">
                        <svg class="w-6 h-6 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span id="file-name" class="text-gray-600">Choose an image</span>
                    </div>
                </label>
            </div>
            <p class="mt-2 text-xs text-gray-500">PNG, JPG, GIF up to 10MB</p>
            <p class="mt-2 text-sm text-red-600">
                <?php
                if (isset($errors['image'])) {
                    echo $errors['image'];
                }
                ?>
        </div>
        </p>

        <!-- Preview Area -->
        <div id="image-preview" class="hidden">
            <label class="block text-sm font-medium text-gray-700 mb-2">Preview</label>
            <img id="preview-img" src="" alt="Preview" class="max-w-full h-auto rounded-lg border border-gray-300">
        </div>

        <!-- Submit Button -->
        <div class="flex items-center space-x-4">
            <button
                type="submit"
                class="px-6 py-2 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-opacity-75 transition">
                Publish Post
            </button>
            <button
                type="reset"
                class="px-6 py-2 bg-gray-200 text-gray-700 font-semibold rounded-lg shadow-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-opacity-75 transition"
                onclick="resetPreview()">
                Cancel
            </button>
        </div>
    </form>
</div>

<script>
    function updateFileName(input) {
        const fileName = document.getElementById('file-name');
        const preview = document.getElementById('image-preview');
        const previewImg = document.getElementById('preview-img');

        if (input.files && input.files[0]) {
            fileName.textContent = input.files[0].name;

            // Show preview
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                preview.classList.remove('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            fileName.textContent = 'Choose an image';
            preview.classList.add('hidden');
        }
    }

    function resetPreview() {
        const fileName = document.getElementById('file-name');
        const preview = document.getElementById('image-preview');
        fileName.textContent = 'Choose an image';
        preview.classList.add('hidden');
    }
</script>