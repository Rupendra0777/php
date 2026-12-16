
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    require 'header.php';
    echo "<h1>Cinema Booking</h1>";

    $customerName = "Mei";
    $customerAge = 20;
    $ticketPrice = 48.50;
    $numberOfTickets = 3;
    $isMember = true;
    $film = ["The Batman", "The Flash", "Oppenheimer"];
    $discountCode = null;

    // Part 1

    echo "Customer Name is " . $customerName;
    echo "<br>";

    var_dump($customerName);
    echo "<br>";

    var_dump($customerAge);
    echo "<br>";

    var_dump($ticketPrice);
    echo "<br>";

    var_dump($numberOfTickets);
    echo "<br>";

    var_dump($isMember);
    echo "<br>";

    var_dump($film);
    echo "<br>";

    var_dump($discountCode);
    echo "<br>";

    // Part 2

    $subtotal = $ticketPrice * $numberOfTickets;

    $bookingFee = 2.00;
    $totalBookingFee = $bookingFee * $numberOfTickets;

    $bookingTotal = $subtotal + $totalBookingFee;

    $point = 10;
    $point = $point + 5;

    $isWithinBudget = $bookingTotal <= 160;

    echo "<h2>Booking Calculation</h2>";
    echo "Subtotal: " . $subtotal . "<br>";
    echo "Total Booking Fee: " . $totalBookingFee . "<br>";
    echo "Booking Total: " . $bookingTotal . "<br>";
    echo "Points: " . $point . "<br>";

    var_dump($isWithinBudget);
    echo "<br>";

    // Part 3

    if ($customerAge < 12) {
        $ticketCategory = "child";

    } elseif ($customerAge >= 12 && $customerAge <= 17) {
        $ticketCategory = "teen";

    } elseif ($customerAge >= 18 && $customerAge <= 64) {
        $ticketCategory = "adult";

    } else {
        $ticketCategory = "senior";
    }

    echo "Ticket Category: " . $ticketCategory;
    echo "<br>";
    echo "<br>";

    // Part 4: While loop

    echo "<h2>Printing Tickets</h2>";

    $ticketNumber = 1;

    while ($ticketNumber <= $numberOfTickets) {
        echo "Printing ticket $ticketNumber<br>";
        $ticketNumber++;
    }

    echo "<br>";

    // Part 4Do-while loop

    $checksRemaining = 3;

    do {
        echo "Booking check in progress...<br>";
        $checksRemaining--;

    } while ($checksRemaining > 0);

    echo "<br>";

    // Part 5: For loop

    for ($seat = 1; $seat <= 5; $seat++) {
        echo "Seat A$seat<br>";
    }
    //part 6 :for each array
    echo "<br>";
    echo " <h2>For each in array</h2>";
    foreach($film as $films){
        echo "$films <br>";
    }
    echo"break and sitch <br>";
    $targetFilm = "The Flash";
    //$targetFilm = "Interstellar";

    foreach ($film as $films) {

        echo "Checking: " . $films . "<br>";

        if ($films == $targetFilm) {
           echo "Target found";
           break;
        }
    }

// Part 6B: Switch statement

echo "<h2>Customer Ticket Message</h2>";

switch ($ticketCategory) {

    case "child":
        echo "Child ticket selected.";
        break;

    case "teen":
        echo "Teen ticket selected.";
        break;

    case "adult":
        echo "Adult ticket selected.";
        break;

    case "senior":
        echo "Senior ticket selected.";
        break;

    default:
        echo "Invalid ticket category.";
        break;
    }
    echo "<h2>Final Booking Summary</h2>";
    echo "Customer Name: " . $customerName . "<br>";
    echo "Customer Age: " . $customerAge . "<br>";
    echo "Ticket Category: " . $ticketCategory . "<br>";
    echo "Ticket Price: " . $ticketPrice . "<br>";
    echo "Number of Tickets: " . $numberOfTickets . "<br>";
    echo "Subtotal: " . $subtotal . "<br>";
    echo "Total Booking Fee: " . $totalBookingFee . "<br>";
    echo "Booking Total: " . $bookingTotal . "<br>";
    echo "<br>";

    echo "<h3>Budget Status</h3>";
    if ($isWithinBudget) {
        echo "Booking is within budget.";
    }else{
        echo "Booking exceeds the budget.";       
    }
     echo "<br>";
     echo "<h3>Selected Films</h3>";
     foreach ($film as $films) {
       echo $films . "<br>";
    }
    ?>
    <?php
    include 'footer.php';
    ?>
</body>
</html>
