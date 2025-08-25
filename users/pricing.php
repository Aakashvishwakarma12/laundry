<body class="splash-index">
    <?php 
    include("../header.php"); 
    include("../connection.php"); // ✅ database connection include karna zaroori hai
    ?>

    <section class="teaser bg-top ">
        <div class="min-space"></div>
        <div class="min-space"></div>
        <div class="min-space"></div>

        <?php 
        // ✅ mysqli query
        $sql = "SELECT * FROM sv_pages WHERE id=3";
        $result = mysqli_query($con, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $query = mysqli_fetch_assoc($result);
            $content = $query['page_content'];
            $page_name = $query['page_name'];
        } else {
            $content = "No content found!";
            $page_name = "Page Not Found";
        }
        ?>

        <h1 class="sub-title"><?php echo $page_name; ?></h1>
        <div class="min-space"></div>
        <div class="min-space"></div>
    </section>

    <?php echo $content; ?>

    <div class="min-space"></div>
    <?php include("../footer.php"); ?>
</body>
</html>
