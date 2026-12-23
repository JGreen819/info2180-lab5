<?php
$host = 'localhost';
$username = 'lab5_user';
$password = 'password123';
$dbname = 'world';

$conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
$stmt = $conn->query("SELECT * FROM countries");

$country = $_GET['country'] ?? ''; //Read country from the URL 
$lookup = $_GET['lookup'] ?? ''; //Read lookup from the URL

if ($lookup === 'cities') {
  $sql = "SELECT cities.name, cities.district, cities.population
          FROM cities
          JOIN countries ON cities.country_code = countries.code
          WHERE countries.name LIKE :country";
  $columns = ['name' => 'Name', 'district' => 'District', 'population' => 'Population'];
} else {
    $sql = "SELECT * FROM countries WHERE name LIKE :country";
    $columns = ['name' => 'Name', 'continent' => 'Continent', 'independence_year' => 'Independence', 'head_of_state' => 'Head of State'];
}

$stmt = $conn->prepare($sql);
$stmt->execute(['country' => "%$country%"]); //Fills in the Run the query

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<table>
  <thread>
    <tr>
    <?php foreach ($columns as $heading): ?>
      <th><?= $heading ?></th>
      <?php endforeach; ?>
    </tr>
  </thread>
  <tbody>
    <?php foreach ($results as $row): ?>
      <tr>
        <?php foreach ($columns as $key => $heading): ?>
          <td><?= htmlspecialchars($row[$key] ?? ''); ?></td>
          <?php endforeach; ?>
      </tr>
    <?php endforeach; ?>
    </tbody>
    </table>


