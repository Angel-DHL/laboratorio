-- =============================================================================
-- Modificación tabla OperMuestras: justificación de rechazo y envío al remitente
-- Ejecutar en la base de datos OPERLABORATORIO (SQL Server)
-- =============================================================================

-- Añadir columna para guardar la justificación cuando se rechaza una muestra
IF NOT EXISTS (
    SELECT 1 FROM sys.columns
    WHERE object_id = OBJECT_ID(N'dbo.OperMuestras') AND name = N'JustificacionRechazo'
)
BEGIN
    ALTER TABLE [dbo].[OperMuestras]
    ADD [JustificacionRechazo] NVARCHAR(MAX) NULL;
END
GO

-- Opcional: fecha/hora del rechazo para auditoría
IF NOT EXISTS (
    SELECT 1 FROM sys.columns
    WHERE object_id = OBJECT_ID(N'dbo.OperMuestras') AND name = N'FechaRechazo'
)
BEGIN
    ALTER TABLE [dbo].[OperMuestras]
    ADD [FechaRechazo] DATETIME NULL;
END
GO
