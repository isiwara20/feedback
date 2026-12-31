<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$reviews = [
    ['Aarav Mehta', 'aarav.mehta@example.com', 'Custom Website', 5, 'Chandila built a super fast business website for us. Everything looks sharp on mobile and desktop.', '2026-01-05 10:15:00'],
    ['Neha Verma', 'neha.verma@example.com', 'E-Commerce Store', 5, 'Our online boutique launched smoothly with easy checkout and clean product pages.', '2026-01-11 14:22:00'],
    ['Kabir Nair', 'kabir.nair@example.com', 'Web Application', 5, 'The booking dashboard they built saved our staff hours every single week.', '2026-01-18 09:40:00'],
    ['Ananya Iyer', 'ananya.iyer@example.com', 'UI/UX Redesign', 4, 'Fresh layout and much better navigation. Our visitors stay noticeably longer now.', '2026-01-24 16:05:00'],
    ['Siddharth Rao', 'siddharth.rao@example.com', 'Landing Page', 5, 'High-converting landing page delivered right on deadline. Great eye for typography.', '2026-01-30 11:30:00'],

    ['Diya Kulkarni', 'diya.kulkarni@example.com', 'Custom Website', 5, 'Very professional team from planning to launch. Loved the gold and dark branding touch.', '2026-02-04 13:10:00'],
    ['Arjun Malhotra', 'arjun.malhotra@example.com', 'E-Commerce Store', 4, 'Payment gateway integration worked flawlessly. Minor tweak needed on filters and they fixed it fast.', '2026-02-10 15:45:00'],
    ['Meera Joshi', 'meera.joshi@example.com', 'Website Maintenance', 5, 'They sped up our old site and fixed all broken mobile layouts within two days.', '2026-02-16 10:00:00'],
    ['Vivaan Deshmukh', 'vivaan.d@example.com', 'Web Application', 5, 'Clean code, reliable backend, and clear weekly progress updates.', '2026-02-22 17:20:00'],
    ['Ishita Bose', 'ishita.bose@example.com', 'UI/UX Redesign', 5, 'Completely transformed our outdated agency site into a modern portfolio.', '2026-02-27 12:15:00'],

    ['Reyansh Kapoor', 'reyansh.kapoor@example.com', 'Custom Website', 5, 'Transparent pricing and zero surprises. Highly recommend Chandila for web development.', '2026-03-04 09:30:00'],
    ['Sanya Gupta', 'sanya.gupta@example.com', 'Landing Page', 5, 'Our ad campaign conversions jumped right after switching to the new landing page.', '2026-03-11 14:50:00'],
    ['Karan Bansal', 'karan.bansal@example.com', 'E-Commerce Store', 4, 'Inventory management is simple and our customers love how fast the store loads.', '2026-03-17 11:05:00'],
    ['Tanya Chawla', 'tanya.chawla@example.com', 'Custom Website', 5, 'Responsive design looks effortless on every phone we tested.', '2026-03-23 16:40:00'],
    ['Aditya Menon', 'aditya.menon@example.com', 'Web Application', 5, 'Built our client portal exactly the way we sketched it out, with extra polish.', '2026-03-29 10:25:00'],

    ['Riya Saxena', 'riya.saxena@example.com', 'UI/UX Redesign', 5, 'Super intuitive user flow and crisp visuals. Our customers noticed immediately.', '2026-04-03 13:55:00'],
    ['Harsh Vardhan', 'harsh.vardhan@example.com', 'Website Maintenance', 4, 'Reliable monthly support and quick security updates whenever needed.', '2026-04-09 15:10:00'],
    ['Kavya Reddy', 'kavya.reddy@example.com', 'Custom Website', 5, 'Delivered ahead of schedule and walked us through how to edit content easily.', '2026-04-16 09:20:00'],
    ['Nikhil Jain', 'nikhil.jain@example.com', 'E-Commerce Store', 5, 'Smooth product search, great mobile menu, and fast image loading.', '2026-04-22 18:00:00'],
    ['Pooja Tiwari', 'pooja.tiwari@example.com', 'Landing Page', 5, 'Simple, elegant, and focused on leads. We started getting inquiries the same day.', '2026-04-28 11:45:00'],

    ['Manav Khanna', 'manav.khanna@example.com', 'Web Application', 5, 'The admin panel is so easy to use and keeps our daily workflow organized.', '2026-05-04 10:35:00'],
    ['Shruti Pillai', 'shruti.pillai@example.com', 'Custom Website', 5, 'Loved how carefully they listened to our brand story and turned it into design.', '2026-05-10 14:15:00'],
    ['Devansh Sood', 'devansh.sood@example.com', 'UI/UX Redesign', 4, 'Modern look and cleaner forms. Bounce rate dropped significantly after launch.', '2026-05-16 16:30:00'],
    ['Anjali Mishra', 'anjali.mishra@example.com', 'E-Commerce Store', 5, 'Best web development experience we have had. Clear communication throughout.', '2026-05-23 12:00:00'],
    ['Raghav Sethi', 'raghav.sethi@example.com', 'Website Maintenance', 5, 'Fixed a critical checkout bug within an hour of us reaching out.', '2026-05-29 17:10:00'],

    ['Nandini Ghosh', 'nandini.ghosh@example.com', 'Custom Website', 5, 'Clean, fast, and SEO-friendly right out of the box. Worth every penny.', '2026-06-03 09:50:00'],
    ['Yash Agarwal', 'yash.agarwal@example.com', 'Landing Page', 5, 'Sharp visuals and strong call-to-action sections that actually convert.', '2026-06-10 13:25:00'],
    ['Simran Kaur', 'simran.kaur@example.com', 'E-Commerce Store', 5, 'Our bakery online orders doubled after launching the new storefront.', '2026-06-16 15:40:00'],
    ['Pranav Hegde', 'pranav.hegde@example.com', 'Web Application', 4, 'Solid custom CRM tailored for our sales team. Very responsive support.', '2026-06-22 10:10:00'],
    ['Aishwarya Roy', 'aishwarya.roy@example.com', 'UI/UX Redesign', 5, 'Elegant redesign that feels premium without being cluttered.', '2026-06-28 16:55:00'],

    ['Dhruv Bhatia', 'dhruv.bhatia@example.com', 'Custom Website', 5, 'From wireframe to live domain, the whole process was smooth and stress-free.', '2026-07-04 11:20:00'],
    ['Kriti Sharma', 'kriti.sharma@example.com', 'Website Maintenance', 5, 'Regular backups, speed tuning, and friendly communication every month.', '2026-07-11 14:05:00'],
    ['Samarth Trivedi', 'samarth.trivedi@example.com', 'E-Commerce Store', 5, 'Checkout works smoothly on both Android and iOS. Great attention to detail.', '2026-07-18 09:15:00'],
    ['Bhavna Yadav', 'bhavna.yadav@example.com', 'Landing Page', 4, 'Delivered quickly for our product launch and handled last-minute edits gracefully.', '2026-07-24 17:35:00'],
    ['Tanmay Dubey', 'tanmay.dubey@example.com', 'Web Application', 5, 'Custom feedback and reporting system works reliably with zero downtime.', '2026-07-30 12:45:00'],

    ['Niharika Sen', 'niharika.sen@example.com', 'Custom Website', 5, 'Our new clinic website makes appointment booking effortless for patients.', '2026-08-05 10:00:00'],
    ['Varun Chopra', 'varun.chopra@example.com', 'UI/UX Redesign', 5, 'Updated our brand identity online and received compliments from every client.', '2026-08-12 15:20:00'],
    ['Mitali Shah', 'mitali.shah@example.com', 'E-Commerce Store', 5, 'Beautiful product galleries and super easy order tracking for our buyers.', '2026-08-19 11:30:00'],
    ['Gaurav Pandey', 'gaurav.pandey@example.com', 'Website Maintenance', 4, 'Migrated our site to a new host with zero downtime. Very dependable.', '2026-08-25 14:50:00'],
    ['Sakshi Arora', 'sakshi.arora@example.com', 'Landing Page', 5, 'Clean typography, balanced spacing, and lightning-fast load speed.', '2026-08-30 16:15:00'],

    ['Kunal Thakur', 'kunal.thakur@example.com', 'Web Application', 5, 'The invoicing module Chandila built streamlined our entire billing process.', '2026-09-05 09:45:00'],
    ['Swati Sinha', 'swati.sinha@example.com', 'Custom Website', 5, 'Truly understood our vision and delivered something even better than expected.', '2026-09-12 13:10:00'],
    ['Mayank Goel', 'mayank.goel@example.com', 'E-Commerce Store', 5, 'Seamless coupon codes and clean order confirmation emails.', '2026-09-18 16:25:00'],
    ['Pallavi Deshpande', 'pallavi.d@example.com', 'UI/UX Redesign', 5, 'Modern, accessible, and easy to read on small screens.', '2026-09-24 10:55:00'],
    ['Rishabh Kumar', 'rishabh.kumar@example.com', 'Website Maintenance', 5, 'Kept our site running smoothly during our biggest seasonal sale.', '2026-09-29 18:10:00'],

    ['Divya Krishnan', 'divya.krishnan@example.com', 'Custom Website', 5, 'Fast turnaround and thoughtful suggestions that improved our user experience.', '2026-10-05 11:00:00'],
    ['Abhishek Tandon', 'abhishek.t@example.com', 'Landing Page', 4, 'Great design and clear messaging for our upcoming workshop.', '2026-10-12 14:40:00'],
    ['Sneha Mahajan', 'sneha.mahajan@example.com', 'E-Commerce Store', 5, 'Loved the clean category layout and quick checkout experience.', '2026-10-19 09:30:00'],
    ['Tarun Grover', 'tarun.grover@example.com', 'Web Application', 5, 'Reliable, secure, and well-structured PHP backend. Easy to maintain.', '2026-10-26 15:15:00'],

    ['Radhika Oberoi', 'radhika.oberoi@example.com', 'UI/UX Redesign', 5, 'Refreshed our entire website before our annual conference. Looked stunning.', '2026-11-03 10:20:00'],
    ['Chirag Solanki', 'chirag.solanki@example.com', 'Custom Website', 5, 'Prompt replies, honest advice, and a polished final website.', '2026-11-11 13:50:00'],
    ['Parul Vyas', 'parul.vyas@example.com', 'Website Maintenance', 5, 'Cleaned up legacy plugins and dramatically improved page speed.', '2026-11-19 16:05:00'],
    ['Nitin Rawat', 'nitin.rawat@example.com', 'E-Commerce Store', 4, 'Very happy with the store design and smooth mobile shopping flow.', '2026-11-27 11:40:00'],

    ['Aditi Kulkarni', 'aditi.kulkarni@example.com', 'Landing Page', 5, 'Our holiday campaign page looked festive, crisp, and loaded in a blink.', '2026-12-06 12:15:00'],
    ['Mohit Jindal', 'mohit.jindal@example.com', 'Web Application', 5, 'Delivered a rock-solid web tool for our team to close out the year strong.', '2026-12-16 15:30:00'],
    ['Zoya Khan', 'zoya.khan@example.com', 'Custom Website', 5, 'Fantastic experience working with Chandila Web Development. Will definitely return for our next project!', '2026-12-26 10:45:00'],

    // Sri Lankan customer reviews
    ['Kasun Perera', 'kasun.perera@example.lk', 'Custom Website', 5, 'Chandila built a crisp website for our business in Colombo. Fast loading and very professional service.', '2026-01-20 11:10:00'],
    ['Nethmi Fernando', 'nethmi.fernando@example.lk', 'E-Commerce Store', 5, 'Our online clothing store in Kandy is now running smoothly with easy mobile checkout. Highly recommended!', '2026-02-14 14:35:00'],
    ['Tharindu Silva', 'tharindu.silva@example.lk', 'Web Application', 5, 'They developed a custom reservation system for our villa in Galle. Our guests love how simple it is to book.', '2026-03-08 09:45:00'],
    ['Dilini Jayawardena', 'dilini.j@example.lk', 'UI/UX Redesign', 5, 'Our company site looks completely modern now. Great communication and quick turnaround from the team.', '2026-04-12 16:20:00'],
    ['Nuwan Bandara', 'nuwan.bandara@example.lk', 'Landing Page', 4, 'Clean landing page for our Negombo tour packages. Started receiving inquiries within the first week.', '2026-05-19 10:30:00'],
    ['Chamari Wijesinghe', 'chamari.w@example.lk', 'Custom Website', 5, 'Very supportive team who patiently handled every update we requested for our tea export website.', '2026-06-25 13:15:00'],
    ['Dinesh Rajapaksa', 'dinesh.r@example.lk', 'Website Maintenance', 5, 'Fixed all our mobile layout issues and improved site speed noticeably. Reliable support for Sri Lankan businesses.', '2026-07-14 15:05:00'],
    ['Sanduni Gunasekara', 'sanduni.g@example.lk', 'E-Commerce Store', 5, 'Launched our Colombo bakery online ordering system ahead of schedule. Smooth experience from start to finish.', '2026-08-22 12:40:00'],
    ['Chathura Jayasinghe', 'chathura.j@example.lk', 'Web Application', 5, 'Built an easy-to-use admin dashboard for tracking orders and customer feedback. Solid PHP work.', '2026-09-15 17:00:00'],
    ['Ishara Senanayake', 'ishara.s@example.lk', 'UI/UX Redesign', 5, 'Stylish, fast, and mobile-friendly redesign. All our clients in Sri Lanka and abroad love the new look.', '2026-10-21 11:50:00'],
    ['Malith Karunaratne', 'malith.k@example.lk', 'Custom Website', 4, 'Honest pricing and a clean final website for our digital agency. Would gladly work with Chandila again.', '2026-11-15 14:25:00'],
    ['Hasini Wickramasinghe', 'hasini.w@example.lk', 'Landing Page', 5, 'Our holiday promotion page looked sharp and loaded super fast on mobile networks. Excellent work!', '2026-12-20 16:10:00'],
];

try {
    $pdo = get_db();

    $checkStmt = $pdo->prepare('SELECT COUNT(*) FROM feedbacks WHERE customer_name = ? AND created_at = ?');
    $insertStmt = $pdo->prepare(
        'INSERT INTO feedbacks (customer_name, customer_email, service_type, rating, message, created_at)
         VALUES (?, ?, ?, ?, ?, ?)'
    );

    $inserted = 0;
    foreach ($reviews as $r) {
        $checkStmt->execute([$r[0], $r[5]]);
        if ((int)$checkStmt->fetchColumn() === 0) {
            $insertStmt->execute($r);
            $inserted++;
        }
    }

    $total = (int)$pdo->query('SELECT COUNT(*) FROM feedbacks')->fetchColumn();
    $msg = "Added {$inserted} new reviews (total reviews in database: {$total}).";

    if (php_sapi_name() === 'cli') {
        echo $msg . PHP_EOL;
    } else {
        set_flash('success', $msg);
        header('Location: index.php#reviews');
        exit;
    }
} catch (Throwable $e) {
    $err = 'Database error: ' . $e->getMessage();
    if (php_sapi_name() === 'cli') {
        fwrite(STDERR, $err . PHP_EOL);
        exit(1);
    }
    set_flash('error', $err);
    header('Location: index.php');
    exit;
}
