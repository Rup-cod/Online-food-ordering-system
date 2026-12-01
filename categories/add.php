<?php

require_once "../config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get Category Name
    $name = trim($_POST["name"]);

    // Get Category Description
    $description = trim($_POST["description"]);


    // Check Empty Fields
    if (empty($name) || empty($description)) {

        $error = "Please fill all fields.";

    } else {

        // Check Duplicate Category
        $check = $conn->prepare(
            "SELECT id FROM categories WHERE name = ?"
        );

        $check->bind_param("s", $name);
        $check->execute();

        $result = $check->get_result();

        if ($result->num_rows > 0) {

            $error = "This category already exists.";

        } else {

            // Insert Category
            $stmt = $conn->prepare(
                "INSERT INTO categories (name, description)
                 VALUES (?, ?)"
            );

            $stmt->bind_param("ss", $name, $description);

            if ($stmt->execute()) {

                header("Location: index.php");
                exit;

            } else {

                $error = "Error: " . $stmt->error;

            }

            $stmt->close();
        }

        $check->close();
    }
}

include "../includes/header.php";

?>

<div class="container mt-4">

    <h2>Add Category</h2>

    <?php if (!empty($error)) { ?>

        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>

    <?php } ?>


    <form method="post">

        <!-- Category Name Input -->

        <div class="mb-3">

            <label for="name" class="form-label">
                Category Name
            </label>

            <input
                type="text"
                name="name"
                id="name"
                class="form-control"
                placeholder="Enter Category Name"
                value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                required
            >

        </div>


        <!-- Category Description -->

        <div class="mb-3">

            <label for="description" class="form-label">
                Category Description
            </label>

            <textarea
                name="description"
                id="description"
                class="form-control"
                rows="4"
                placeholder="Enter Category Description"
                required
            ><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>

        </div>


        <!-- Buttons -->

        <button
            type="submit"
            name="save"
            class="btn btn-success">

            Save

        </button>

        <a
            href="index.php"
            class="btn btn-secondary">

            Back

        </a>

    </form>

</div>

<?php

include "../includes/footer.php";

?>