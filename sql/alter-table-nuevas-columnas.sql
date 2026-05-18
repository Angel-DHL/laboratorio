-- =====================================================
-- ALTER TABLE: Agregar nuevas columnas a OperCalibraciones (Versión Segura)
-- Fecha: 2026-05-18
-- Descripción: 
--   1. ServicioTipo: Para indicar si el servicio es Externo o Interno
--   2. InfCalibracionExt: Para guardar el link del Informe de Calibración
--      (Configurado como NVARCHAR(MAX) para permitir URLs de SharePoint extremadamente largas)
-- Nota: Este script es idempotente (se puede ejecutar varias veces sin lanzar errores).
-- =====================================================

-- 1. Agregar columna ServicioTipo si no existe
IF NOT EXISTS (
    SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = 'dbo' 
      AND TABLE_NAME = 'OperCalibraciones' 
      AND COLUMN_NAME = 'ServicioTipo'
)
BEGIN
    ALTER TABLE [dbo].[OperCalibraciones] 
    ADD ServicioTipo VARCHAR(20) NULL DEFAULT 'Interno';
    PRINT 'Columna ServicioTipo agregada correctamente.';
END
ELSE
BEGIN
    PRINT 'La columna ServicioTipo ya existe.';
END;

-- 2. Agregar o actualizar columna InfCalibracionExt
IF NOT EXISTS (
    SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = 'dbo' 
      AND TABLE_NAME = 'OperCalibraciones' 
      AND COLUMN_NAME = 'InfCalibracionExt'
)
BEGIN
    ALTER TABLE [dbo].[OperCalibraciones] 
    ADD InfCalibracionExt NVARCHAR(MAX) NULL;
    PRINT 'Columna InfCalibracionExt agregada correctamente como NVARCHAR(MAX).';
END
ELSE
BEGIN
    -- Si ya existe, nos aseguramos de que sea NVARCHAR(MAX) para links largos
    ALTER TABLE [dbo].[OperCalibraciones] 
    ALTER COLUMN InfCalibracionExt NVARCHAR(MAX) NULL;
    PRINT 'La columna InfCalibracionExt ya existía. Se actualizó su tamaño a NVARCHAR(MAX) de forma segura.';
END;

GO
