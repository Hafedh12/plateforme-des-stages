<?php
if (!isset($pdo)) {
    die('<div class="alert alert-danger">Erreur: Contexte du dashboard non chargé.</div>');
}

$stage_id = $_GET['id'] ?? null;

if (!$stage_id || !is_numeric($stage_id)) {
    echo '<div class="alert alert-danger">Identifiant de stage manquant ou invalide.</div>';
    return;
}

$stage_titre = 'Stage Inconnu';
try {
    $stmt_titre = $pdo->prepare("SELECT titre FROM stages WHERE id_stage = ?");
    $stmt_titre->execute([$stage_id]);
    if ($info = $stmt_titre->fetch()) {
        $stage_titre = htmlspecialchars($info['titre']);
    }
} catch (\PDOException $e) {
}

?>

<h2 class="text-primary fw-bold mb-4 border-bottom pb-2">📂 Candidatures Reçues pour : <?= $stage_titre ?></h2>
<p class="lead">Gérez les postulants en consultant leurs profils et en modifiant leur statut (Pré-sélectionné, Refusé, etc.).</p>

<?php
try {
    $stmt_candidatures = $pdo->prepare('
        SELECT 
            c.id_candidature, 
            c.date_candidature, 
            c.statut AS statut_candidature,
            d.prenom,
            d.nom,
            d.email,
            d.telephone,
            d.cv_path
        FROM candidatures c
        JOIN candidats d ON c.id_candidat = d.id_candidat
        WHERE c.id_stage = ?
        ORDER BY c.date_candidature ASC
    ');
    $stmt_candidatures->execute([$stage_id]);
    $candidatures = $stmt_candidatures->fetchAll();

    if (empty($candidatures)):
        ?>
        <div class="alert alert-info mt-4">
            Aucune candidature n'a été soumise pour cette offre de stage pour le moment.
        </div>
        <?php
    else:
        ?>
        <div class="table-responsive mt-4">
            <table class="table table-hover table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Candidat</th>
                        <th class="text-center">Contact</th>
                        <th class="text-center">Postulé le</th>
                        <th class="text-center">CV</th>
                        <th class="text-center">Statut Actuel</th>
                        <th class="text-center">Décision de l'Admin</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($candidatures as $candidature): 
                        
                        $statut_badge = 'bg-secondary';
                        switch ($candidature['statut_candidature']) {
                            case 'En attente':
                                $statut_badge = 'bg-warning text-dark';
                                break;
                            case 'Acceptée':
                                $statut_badge = 'bg-success';
                                break;
                            case 'Refusée':
                                $statut_badge = 'bg-danger';
                                break;
                            case 'Présélectionnée':
                                $statut_badge = 'bg-info';
                                break;
                        }
                        
                        ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($candidature['prenom']) . ' ' . htmlspecialchars($candidature['nom']) ?></strong>
                            </td>
                            <td class="small text-center">
                                E: <a href="mailto:<?= htmlspecialchars($candidature['email']) ?>"><?= htmlspecialchars($candidature['email']) ?></a><br>
                                T: <?= htmlspecialchars($candidature['telephone']) ?>
                            </td>
                            <td class="text-center">
                                <?= date('d/m/Y', strtotime($candidature['date_candidature'])) ?>
                            </td>
                            <td class="text-center">
                                <?php if ($candidature['cv_path']): ?>
                                    <a href="<?= htmlspecialchars($candidature['cv_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary" title="Voir le CV du candidat">
                                        <i class="bi bi-file-earmark-pdf-fill"></i> Voir CV
                                    </a>
                                <?php else: ?>
                                    <span class="text-danger small">Non fourni</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <span class="badge <?= $statut_badge ?> fw-bold p-2">
                                    <?= htmlspecialchars($candidature['statut_candidature']) ?>
                                </span>
                            </td>
                            <td>
                                <form action="admin_modifier_statut_traitement.php" method="POST" class="d-flex justify-content-center align-items-center">
                                    <input type="hidden" name="id_candidature" value="<?= $candidature['id_candidature'] ?>">
                                    <input type="hidden" name="id_stage" value="<?= $stage_id ?>">
                                    
                                    <select name="nouveau_statut" class="form-select form-select-sm me-2" required>
                                        <option value="">Changer le statut</option>
                                        <option value="Présélectionnée">Présélectionner</option>
                                        <option value="Refusée">Refuser / Déscalifier</option>
                                        <option value="Acceptée">Accepter (Final)</option>
                                        <option value="En attente">Remettre En attente</option>
                                    </select>
                                    
                                    <button type="submit" class="btn btn-sm btn-dark" title="Appliquer le nouveau statut">
                                        <i class="bi bi-check-circle-fill"></i> OK
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
    endif;

} catch (\PDOException $e) {
    echo '<div class="alert alert-danger mt-4">Erreur lors du chargement des candidatures: ' . $e->getMessage() . '</div>';
}
?>

<div class="mt-4">
    <a href="admin_dashboard.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour au Dashboard
    </a>
</div>