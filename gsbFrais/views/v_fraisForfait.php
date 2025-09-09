<h3>Etat de tous les frais par visiteur</h3>

<div class="encadre">
    <form method="post" action="index.php?uc=fraisForfait&action=afficherForm" class="form-visu">
        <fieldset>
            <legend>Visiteur</legend>
            <p>
                Numéro :
                <select name="idVisiteur">
                    <option value="">-- Sélectionner --</option>
                    <?php foreach($visiteurs as $v){ $sel = (isset($idVisiteurSelectionne) ? $idVisiteurSelectionne : $_SESSION['idVisiteur']) === $v['id'] ? 'selected' : '';?>
                        <option value="<?php echo $v['id']; ?>" <?php echo $sel; ?>><?php echo htmlspecialchars($v['id']); ?></option>
                    <?php } ?>
                </select>
                &nbsp;&nbsp;
                Type de frais :
                <select name="typeFrais">
                    <option value="">-- Sélectionner --</option>
                    <?php foreach($typesFrais as $tf){ ?>
                        <option value="<?php echo $tf['id']; ?>" <?php if(isset($idFrais) && $idFrais===$tf['id']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($tf['libelle']); ?>
                        </option>
                    <?php } ?>
                </select>
                &nbsp;&nbsp;
                <button type="submit">Afficher</button>
            </p>
        </fieldset>
    </form>

    <?php if (!empty($sommesParMois)) { ?>
        <h4>Frais au forfait</h4>
        <table class="listeLegere">
            <tr>
                <th class="date">Mois</th>
                <th class="montant">Montant</th>
            </tr>
            <?php foreach($sommesParMois as $mois => $montant){
                $numAnnee = substr($mois,0,4);
                $numMois = substr($mois,4,2);
            ?>
                <tr>
                    <td><?php echo $numMois.'-'.$numAnnee; ?></td>
                    <td><?php echo number_format($montant, 2, ',', ' '); ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } ?>
</div>