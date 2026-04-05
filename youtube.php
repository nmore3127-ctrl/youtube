<?php
// যে ইউটিউব লিঙ্কে পাঠাতে চান সেটি নিচে দিন
$destination_url = "https://www.youtube.com/watch?v=5dVRuDk4yNU";
// রিডাইরেক্ট করা
header("Location: $destination_url", true, 302);
?>
<!DOCTYPE html>
<html>
<head>
    <meta property="og:title" content="নতুন নাটক ২০২৬ সালের" />
    <meta property="og:description" content="5 Million views just 2 days" />
    <meta property="og:image" content="https://i.ytimg.com/vi/5dVRuDk4yNU/maxresdefault.jpg" />
    <meta property="og:url" content="<?php echo $destination_url; ?>" />
    <meta property="og:type" content="video.other" />
    
    <link rel="canonical" href="<?php echo $destination_url; ?>">
    <title>Redirecting...</title>
</head>
<body>
    <p>If you are not redirected, <a href="<?php echo $destination_url; ?>">click here</a>.</p>
</body>
</html>