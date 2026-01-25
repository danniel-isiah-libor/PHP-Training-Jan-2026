<div>
    <label for="<?= $attribute['id'] ?>" class="block text-sm/6 font-medium text-gray-100">
        <?= $attribute['label'] ?>
    </label>
    <div class="mt-2">
        <input id="<?= $attribute['id'] ?>" type="<?= $attribute['type'] ?>" name="<?= $attribute['id'] ?>"
            autocomplete="<?= $attribute['id'] ?>" value="<?= htmlspecialchars($old[$attribute['id']] ?? '') ?>"
            class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />

        <p class="text-xs text-red-600">
            <?php
            if (isset($errors[$attribute['id']])) {
                echo $errors[$attribute['id']];
            }
            ?>
        </p>
    </div>
</div>
