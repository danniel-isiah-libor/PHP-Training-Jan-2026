<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div>
        <label for="<?php echo $attribute['id']; ?> class=" block text-sm/6 font-medium text-gray-100">First Name</label>
        <div class="mt-2">
            <input id="<?php echo $attribute['id']; ?>" type="text" name="fname" required autocomplete="name" class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
        </div>

        <div>
            <label for="<?php echo $attribute['id']; ?>" class="block text-sm/6 font-medium text-gray-100">Last Name</label>
            <div class="mt-2">
                <input id=<?php echo $attribute['id']; ?> type="text" name="lname" required autocomplete="name" class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
            </div>
        </div>


</body>

</html>