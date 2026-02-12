<!DOCTYPE html>
<html>
<head>
</head>
<body> 
    <?php
        session_start(); // avvia la sessione
        if (!isset($_SESSION['soluzione'])) {
            $soluzione="";
            for($i = 0; $i < 4; $i++)
            {
                $soluzione.=rand(1,6);
            } 
            $_SESSION['soluzione'] = $soluzione;
            paginaVuota();
            echo "Hocreato la soluzione";
        }
        else{
            $soluzione = $_SESSION['soluzione'];
            if(isset($_GET['tentativo']))
            {
                $tentativo = $_GET['tentativo'];
                $punteggio = calcolaPunteggio($soluzione, $tentativo);
                echo "<h2> punteggio ottenuto </h2>";
                echo json_encode($punteggio);
                echo "<h3>  di seguito il numero della soluzione </h3>";
                echo "<h4> soluzione .htmlspecialchars($soluzione)</h4>";
                echo "<h5> tntativo ..htmlspecialchars($tentativo)</h5>";
                session_destroy();
            }
            /*echo "<h2> punteggio ottenuto . htmlspecialchars($punteggio)</h2>";
            echo "<h3>  di seguito il numero della soluzione </h3>";
            echo "<h4> soluzione .htmlspecialchars($soluzione)</h4>";
            echo "<h5> tntativo ..htmlspecialchars($stentativo)</h5>";
            echo "<table>\n";
            echo "<tr>\n";
            echo "\t<th>N</th>\n";
            echo "\t<th>Tentativo</th>\n";
            echo "\t<th>Punteggio</th>\n";
            echo "</tr>\n";
            for($i=0; $i<6; $i++) {
                $n=6-$i;
                echo "<tr>\n";
                echo "\t<td>$n</td>\n\t<td>___</td>\n\t<td>___</td>\n";
                echo "</tr>\n";    
            }
            echo "</table>";
            echo "<form method='get' action='mastermind.php'>";
            echo "tentativo:";
            echo "<input type='text' name='tentativo'></input>";
            echo "<button type='submit' value='x'>Invia tentativo</button> ";
            echo "</form>";*/

        }

        function paginaVuota() {

            echo "<table>\n";
            echo "<tr>\n";
            echo "\t<th>N</th>\n";
            echo "\t<th>Tentativo</th>\n";
            echo "\t<th>Punteggio</th>\n";
            echo "</tr>\n";
            for($i=0; $i<6; $i++) {
                $n=6-$i;
                echo "<tr>\n";
                echo "\t<td>$n</td>\n\t<td>___</td>\n\t<td>___</td>\n";
                echo "</tr>\n";    
            }
            echo "</table>";
            echo "<form method='GET' action='mastermind.php'>";
            echo "tentativo:";
            echo "<input type='text' name='tentativo'></input>";
            echo "<button type='submit' value='x'>Invia tentativo</button> ";
            echo "</form>";
        }

        function calcolaPunteggio($soluzione, $tentativo)
        {
            $uguali = array("N" => 0, "B" => 0);
            if($soluzione == $tentativo)
            {
                $uguali["N"] = 4;
                $uguali["B"] = 0;
            }
            else{
                //$sol = str_split($soluzione, 4);
               // $ten = str_split($tentativo, 4);
                $sol = array_map('intval', str_split($soluzione));
                $ten = array_map('intval', str_split($tentativo));
                $pos = 0;
                $fuori_pos = 0;
                for($i = 0; $i < 4; $i++)
                {
                    for($j = 0; $j < 4; $j++)
                    {
                        if(($sol[$i] == $ten[$j]) && ($i == $j))
                        {
                            $pos++;
                        }
                        else if($sol[$i] == $ten[$j])
                        {
                            $fuori_pos++;
                        }
                    } 
                }
                $uguali["N"] = $pos;
                $uguali["B"] = $fuori_pos;
            }
            return $uguali;
        }
    ?> 
   <form method="GET" action="mastermind.php">

    <input type="text" name="tentativo"></input>
    <button type="submit" value="x">Invia tentativo</button>
    </form>
</body>
</html>