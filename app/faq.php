<?php
$pageTitle = "Frequently Asked Questions";

$faqs = [
    [
        "question" => "What is your return policy?",
        "answer" => "We offer a 30-day return policy for all unused items in their original packaging. Please contact our customer support team to initiate a return."
    ],
    [
        "question" => "How long does shipping take?",
        "answer" => "Shipping times vary depending on your location. Typically, domestic orders are delivered within 3-5 business days, while international orders may take 7-14 business days."
    ],
    [
        "question" => "Do you offer international shipping?",
        "answer" => "Yes, we ship to most countries worldwide. Shipping costs and delivery times may vary depending on the destination."
    ],
    [
        "question" => "How can I track my order?",
        "answer" => "Once your order has been shipped, you will receive a confirmation email with a tracking number. You can use this number to track your package on our website or the carrier's website."
    ],
    [
        "question" => "What payment methods do you accept?",
        "answer" => "We accept all major credit cards (Visa, MasterCard, American Express), PayPal, and Apple Pay."
    ]
];

ob_start();
?>

<h1 class="text-3xl font-bold mb-8 text-center">Frequently Asked Questions</h1>

<div class="max-w-2xl mx-auto">
    <?php foreach ($faqs as $faq): ?>
        <div class="mb-6 bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-4 bg-purple-600 text-white font-semibold">
                <?php echo htmlspecialchars($faq['question']); ?>
            </div>
            <div class="p-4">
                <?php echo htmlspecialchars($faq['answer']); ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php
$content = ob_get_clean();
include 'layout.php';
?>

