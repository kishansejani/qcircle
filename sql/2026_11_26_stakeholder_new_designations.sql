-- New Designations named in the client's "App" sheet (Producer, Lens, Fitter, Mail, Logistic).
-- Existing values are kept as they are. Run once on the live database.
ALTER TABLE `stakeholder`
  MODIFY `s_type` ENUM('Admin','Customer','Dispenser','Delivery','Employee','Personnel','Supplier','Transporter','User','Doctor','Producer','Lens','Fitter','Mail','Logistic') NOT NULL DEFAULT 'Customer';
