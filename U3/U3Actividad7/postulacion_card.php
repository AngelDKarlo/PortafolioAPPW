<div class="postulacion-card <?php echo $post['estado']; ?>">
    <div class="postulacion-header">
        <div style="flex: 1;">
            <h3><?php echo htmlspecialchars($post['titulo']); ?></h3>
            <div class="postulacion-meta">
                <span>📤 Publicado por: <?php echo htmlspecialchars($post['nombre_publicador']); ?></span>
                <span>📅 Postulado el: <?php echo date('d/m/Y H:i', strtotime($post['fecha_postulacion'])); ?></span>
            </div>
        </div>
        <span class="badge badge-<?php echo $post['estado']; ?>">
            <?php 
                $estados = [
                    'pendiente' => '⏳ Pendiente',
                    'aceptado' => '✓ Aceptado',
                    'rechazado' => '✗ Rechazado'
                ];
                echo $estados[$post['estado']] ?? $post['estado'];
            ?>
        </span>
    </div>
    
    <div class="trabajo-info">
        <?php if ($post['ubicacion']): ?>
            <div class="info-item">
                📍 <?php echo htmlspecialchars($post['ubicacion']); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($post['salario']): ?>
            <div class="info-item">
                💰 <?php echo htmlspecialchars($post['salario']); ?>
            </div>
        <?php endif; ?>
        
        <div class="info-item">
            ⏰ <?php
                $tipos = [
                    'tiempo_completo' => 'Tiempo Completo',
                    'medio_tiempo' => 'Medio Tiempo',
                    'freelance' => 'Freelance',
                    'practicas' => 'Prácticas'
                ];
                echo $tipos[$post['tipo']] ?? $post['tipo'];
            ?>
        </div>
    </div>
    
    <div class="mi-mensaje">
        <strong>Tu mensaje:</strong>
        <p><?php echo nl2br(htmlspecialchars($post['mensaje'])); ?></p>
    </div>
    
    <?php if ($post['fecha_respuesta']): ?>
        <p style="color: #666; font-size: 13px; margin-top: 15px; font-style: italic;">
            <?php if ($post['estado'] === 'aceptado'): ?>
                ✅ Respuesta recibida el <?php echo date('d/m/Y H:i', strtotime($post['fecha_respuesta'])); ?>
            <?php else: ?>
                Respuesta recibida el <?php echo date('d/m/Y H:i', strtotime($post['fecha_respuesta'])); ?>
            <?php endif; ?>
        </p>
    <?php endif; ?>
</div>
