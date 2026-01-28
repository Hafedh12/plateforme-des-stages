<?php

if (!isset($pdo) || !isset($candidat_id)) {
    die('<div class="alert alert-danger">Erreur: Contexte du dashboard non chargé.</div>');
}
?>

<h2 class="text-primary fw-bold mb-4 border-bottom pb-2">📋 Suivi de Mes Candidatures</h2>
<p class="lead">Retrouvez ci-dessous la liste des stages auxquels vous avez postulé et le statut actuel de votre candidature.</p>

<?php
try {
    $stmt_suivi = $pdo->prepare('
        SELECT 
            c.date_candidature, 
            c.statut, 
            s.titre, 
            s.id_stage
        FROM candidatures c
        JOIN stages s ON c.id_stage = s.id_stage
        WHERE c.id_candidat = ?
        ORDER BY c.date_candidature DESC
    ');
    $stmt_suivi->execute([$candidat_id]);
    $candidatures_suivi = $stmt_suivi->fetchAll();

    if (empty($candidatures_suivi)):
        ?>
        <div class="alert alert-info mt-4">
            Vous n'avez pas encore postulé à une offre de stage.
            <a href="candidat_dashboard.php?page=offres" class="alert-link">Parcourez les offres disponibles ici.</a>
        </div>
        <?php
    else:
        ?>
        <div class="table-responsive mt-4">
            <table class="table table-hover table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Stage Postulé</th>
                        <th class="text-center">Date de Postulation</th>
                        <th class="text-center">Statut Actuel</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($candidatures_suivi as $candidature): 
                        
                        $statut_badge = 'bg-secondary';
                        switch ($candidature['statut']) {
                            case 'En attente':
                                $statut_badge = 'bg-warning text-dark';
                                break;
                            case 'Acceptée':
                                $statut_badge = 'bg-success';
                                break;
                            case 'Refusée':
                                $statut_badge = 'bg-danger';
                                break;
                        }
                        
                        ?>
                        <tr>
                            <td>
                                <i class="bi bi-briefcase me-2"></i> 
                                <?= htmlspecialchars($candidature['titre']) ?>
                            </td>
                            <td class="text-center">
                                <?= date('d/m/Y à H:i', strtotime($candidature['date_candidature'])) ?>
                            </td>
                            <td class="text-center">
                                <span class="badge <?= $statut_badge ?> fw-bold p-2">
                                    <?= htmlspecialchars($candidature['statut']) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="candidat_stage_details.php?id=<?= $candidature['id_stage'] ?>" class="btn btn-sm btn-outline-info" title="Voir les détails du stage">
                                    <i class="bi bi-eye"></i> Détails
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
    endif;

} catch (\PDOException $e) {
    echo '<div class="alert alert-danger mt-4">Erreur lors du chargement de vos candidatures.</div>';
}
?>