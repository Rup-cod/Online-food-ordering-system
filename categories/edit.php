<?php
require_once "../config/db.php";

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if ($id <= 0) {
    die("Invalid Category ID");
}

$stmt = mysqli_prepare($conn, "SELECT * FROM categories WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$row) {
    die("Category not found");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($name == "") {
        $error = "Category name is required.";
    } else {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE categories SET name = ?, description = ? WHERE id = ?"
        );

        mysqli_stmt_bind_param($stmt, "ssi", $name, $description, $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        } else {
            $error = "Category update failed.";
            mysqli_stmt_close($stmt);
        }
    }

    $row["name"] = $name;
    $row["description"] = $description;
}

include "../includes/header.php";
?><div class="container mt-4"><h2>Edit Category</h2>

<?php if ($error != ""): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="post">

    <div class="mb-3">
        <label for="name" class="form-label">Category Name</label>

        <input
            type="text"
            id="name"
            name="name"
            class="form-control"
            value="<?= htmlspecialchars($row["name"], ENT_QUOTES, "UTF-8") ?>"
            required
        >
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Category Description</label>

        <textarea
            id="description"
            name="description"
            class="form-control"
            rows="4"
        ><?= htmlspecialchars($row["description"] ?? "", ENT_QUOTES, "UTF-8") ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">
        Update Category
    </button>

    <a href="index.php" class="btn btn-secondary">
        Back
    </a>

</form>

</div><?php include "../includes/footer.php"; ?>