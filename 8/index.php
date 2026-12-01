<?php

$query="SELECT 
    h.id,
    h.cim,
    h.datum,
    COALESCE(k.szoveg, 'Még nincs hozzászólás') AS elso_komment
FROM hirek h
LEFT JOIN kommentek k ON k.id = (
    SELECT k2.id 
    FROM kommentek k2 
    WHERE k2.hir_id = h.id 
    ORDER BY k2.datum ASC, k2.id ASC 
    LIMIT 1
)
WHERE YEAR(h.datum) = 2024 AND MONTH(h.datum) = 11
ORDER BY h.datum DESC
LIMIT 5";

?>


<a href="uj_rovat.php" class="gomb">Új rovat</a>