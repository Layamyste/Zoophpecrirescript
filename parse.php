<?php
    $rawFile = file_get_contents("./donneesAnimaux.csv");
    $rawFile = explode("\n",$rawFile);
    $i = 1;
    $mesRegimes = [];
    $mesRegimesAvecId = [];
    while($i < count($rawFile)){
        $ligneCourante = explode(";",$rawFile[$i]);
        $regimeAnimal = $ligneCourante[6];
        if(!in_array($regimeAnimal,$mesRegimes)){
            $mesRegimes[] = $regimeAnimal;
        }

        $i++;
    }
    $insertSQL = "INSERT INTO Regime VALUES (:id:,':nomregime:');";
    $id = 1;
    foreach($mesRegimes as $monRegime){
        $requete = str_replace(":id:",$id,$insertSQL);
        $requete = str_replace(":nomregime:",$monRegime,$requete);
        echo $requete . "<br/>";
        $monRegimeAvecId= [];
        $monRegimeAvecId[0] = $id;
        $monRegimeAvecId[1] = $monRegime;
        $mesRegimesAvecId[] = $monRegimeAvecId;
        $id++;
    }
    $i = 1;
    $mesEnclos = [];
    $mesCodesEnclos = [];
    while($i < count($rawFile)){
        $ligneCourante = explode(";",$rawFile[$i]);
        $enclos = $ligneCourante[7];
        if(!in_array($enclos,$mesCodesEnclos)){
            $leRegime = $ligneCourante[6];
            $monEnclosAvecLeRegime = [];
            $monEnclosAvecLeRegime[] = $enclos;
            $monEnclosAvecLeRegime[] = $leRegime;
            $mesEnclos[] = $monEnclosAvecLeRegime;
            $mesCodesEnclos[] = $enclos;
        }

        $i++;
    }
    
    /*
    echo "<br/><pre>";
    print_r($mesEnclos);
    echo "</pre>";
    */

    $insertSQL = "INSERT INTO Enclos VALUES (':id:',':nomenclos:',:idregime:);";
    foreach($mesEnclos as $enclosCourant){
        $requete = str_replace(":id:",$enclosCourant[0],$insertSQL);
        $requete = str_replace(":nomenclos:","Enclos " . $enclosCourant[0][1],$requete);
        $regime = $enclosCourant[1];
        $idRegime;
        foreach($mesRegimesAvecId as $regimeCourant){
            if($regimeCourant[1] == $regime){
                $idRegime = $regimeCourant[0];
            }
        }
        $requete = str_replace(":idregime:",$idRegime,$requete);
        echo $requete . "<br/>";
    }

?>

je récupère le contenu de mon fichier
Je sépare les lignes les unes des autres
Pour chaque ligne
Je sépare les champs les un des autres
Je récupère le regime animal 
Si je n'ai pas encore trouvé ce régime animal 
j'ajoute ce régime a ma liste de régime
Sinon je passe a la ligne suivante
Une fois mes régimes récupérés, je prépare une requete type : INSERT
Pour chaque régime, je replace les champs de ma requete type et je l'affiche.
Maintenant je m'occupe des enclos

Pour chaque ligne du CSV ?
Je separe les champs des autres
Je recupere le code de l'enclos
Si je n'ai pas encore trouvé cet enclos
Je l'ajoute a ma liste des enclos trouvés, j'ajoute son code et son regimeAnimal
Sinon je passe a ligne suivante
Une fois mes enclos trouvés, je prépare une requete type : INSERT ?
A chaque enclos
Je remplace les champs de ma requete type, et je remplace le regimeAnimal par l'id généré plus tot
J'affiche ma requete

