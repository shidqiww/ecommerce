<?php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';

class ProductController extends BaseController {
    private $productModel;
    private $categoryModel;

    public function __construct() {
        parent::__construct();
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index() {
        // session is started in BaseController constructor

        $where = "";
        if (isset($_GET['category'])) {
            $where = "WHERE id_category = " . (int)$_GET['category'];
        }
        if (isset($_GET['search'])) {
            $search = $this->productModel->escapeString($_GET['search']);
            $where = "WHERE nama_product LIKE '%$search%'";
        }

        $products = $this->productModel->getAllProducts($where);
        $categories = $this->categoryModel->getAllCategories();

        // Get featured products (highest rated)
        $featured = $this->productModel->getFeaturedProducts();

        // Get latest products
        $latest = $this->productModel->getLatestProducts();

        $productsData = [];
        while ($row = mysqli_fetch_assoc($products)) {
            $row['avg_rating'] = $this->productModel->getAvgRating($row['id_product']);
            $productsData[] = $row;
        }
        $categoriesData = [];
        while ($row = mysqli_fetch_assoc($categories)) {
            $categoriesData[] = $row;
        }
        $featuredData = [];
        while ($row = mysqli_fetch_assoc($featured)) {
            $row['avg_rating'] = $this->productModel->getAvgRating($row['id_product']);
            $featuredData[] = $row;
        }
        $latestData = [];
        while ($row = mysqli_fetch_assoc($latest)) {
            $row['avg_rating'] = $this->productModel->getAvgRating($row['id_product']);
            $latestData[] = $row;
        }

        $data = [
            'products' => $productsData,
            'categories' => $categoriesData,
            'featured' => $featuredData,
            'latest' => $latestData
        ];

        // render via BaseController helper (merges common data)
        $this->render(__DIR__ . '/../views/product/index.php', $data);
    }

    public function detail($id) {
        $id = intval($id); 
        // session is started in BaseController constructor

        $product = $this->productModel->getProductById($id);

        // Get reviews
        $reviewsQuery = $this->productModel->getReviews($id);
        $reviews = [];
        while ($row = mysqli_fetch_assoc($reviewsQuery)) {
            $reviews[] = $row;
        }

        $avg_rating = $this->productModel->getAvgRating($id);
        $total_reviews = count($reviews);

        // Get related products
        $related = $this->productModel->getRelatedProducts($product['id_category'], $id);
        $relatedData = [];
        while ($row = mysqli_fetch_assoc($related)) {
            $row['avg_rating'] = $this->productModel->getAvgRating($row['id_product']);
            $relatedData[] = $row;
        }

        $data = [
            'product' => $product,
            'reviews' => $reviews,
            'avg_rating' => $avg_rating,
            'total_reviews' => $total_reviews,
            'related' => $relatedData,
            'id' => $id
        ];

        // render via BaseController helper (merges common data)
        $this->render(__DIR__ . '/../views/product/detail.php', $data);
    }
}
?>