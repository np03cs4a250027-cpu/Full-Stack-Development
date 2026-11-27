<?php

        $resources = [
    [
      "Category Label"=>"Programming",
      "title" => "Web Development",
      "description" => " Learn HTML, CSS and JavaScript to create interactive and responsive websites.",
      "image" => "3.jfif",
      "alt" => "Types of coding in the background",
      "category" => [
        "title_length" => 11,
      ],
      "Beginner_Courses" => "Beginner"
    ],

    [
      "Category Label"=>"Database",
      "title" => "Database Systems",
      "description" => "Understand databases, SQL queries and data management.",
      "image" => "4.jfif",
      "alt" => "Database icon",
      "category" => [
        "title_length" => 8,
      ],
      "Beginner_Courses" => "Beginner"
    ],

    [
      "Category Label"=>"Technology",
      "title" => "Artificial Intelligence ",
      "description" => " Explore AI concepts, machine learning and new technologies.",
      "image" => "5.webp",
      "alt" => "Icons related to AI ",
      "category" => [
        "title_length" => 10,
      ],
      "Beginner_Courses" => "Intermediate"
    ],

    [
      "Category Label"=>"Security",
      "title" => "Cyber Security",
      "description" => "Learn about online safety, networks and information security.",
      "image" => "6.jfif",
      "alt" => "Security icon ",
      "category" => [
        "title_length" => 8,
      ],
      "Beginner_Courses" => "Intermediate"
    ],
     [
      "Category Label"=>"Design",
      "title" => "UI/UX Design",
      "description" => "Discover user experience principles and interface design.",
      "image" => "7.jfif",
      "alt" => "UI/UX Design icon ",
      "category" =>[
        "title_length" => 6,
      ],
      "Beginner_Courses" => "Intermediate"
    ]
];
    ?>


<?php

echo "<h2>Total resource</h2>";

echo "Total resources: ".count($resources)."<br>";

echo "<br>";

echo "<h2>Title list </h2>";
$titles = array_column($resources,"title");
foreach($titles as $title){
    echo $title. "<br>";
}

echo "<br>";

echo "<h2>Reversing the title</h2>";

$rev = array_reverse($resources);
foreach($rev as $rev_resource){
    echo $rev_resource["title"]. "<br>";
}

echo "<br>";

echo "<h2>Filtering</h2>";
$filter_beginner = array_filter($resources, fn($resources)=>$resources["Beginner_Courses"]==="Beginner");
foreach($filter_beginner as $filt){
    echo $filt["title"]."<br>";
}

echo "<br>";

echo "<h2>Title length</h2>";
$courseSummaries = array_map(fn($resources) => $resources["title"] . " (" . $resources["category"]["title_length"] . ")",
  $resources
);
foreach ($courseSummaries as $summary) {
    echo ($summary) . "<br>";
}

?>