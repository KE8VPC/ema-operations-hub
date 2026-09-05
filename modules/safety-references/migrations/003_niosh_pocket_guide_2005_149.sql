-- NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, September 2007 third printing.
-- Extracted from the administrator-supplied official PDF. Records intentionally require verification.
SET @niosh_npg_catalog_id=(SELECT id FROM safety_reference_catalogs WHERE catalog_key='niosh-npg' LIMIT 1);
SET @niosh_npg_import_user_id=(SELECT id FROM users WHERE is_active=1 ORDER BY id LIMIT 1);

INSERT INTO safety_references(
 catalog_id,reference_key,title,edition,revision_label,method_number,cas_number,analytes,
 sampling_medium,technique,keywords,summary,official_url,published_on,source_retrieved_at,
 source_index_url,import_hash,imported_by,source_status,is_enabled,created_by,updated_by,created_at,updated_at
) VALUES
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0001-acetaldehyde','Acetaldehyde','September 2007, third printing','Publication 2005-149, PDF page 32',NULL,'75-07-0','Acetaldehyde',NULL,'NIOSH 2018, 2538, 3507 OSHA 68','Acetic aldehyde, Ethanal, Ethyl aldehyde','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 32.
Formula: CH3CHO
RTECS: AB1925000
IDLH: Ca [2000 ppm]
Exposure limits: NIOSH REL: Ca OSHA PEL†: TWA 200 ppm (360 mg/m3) See Appendix A See Appendix C (Aldehydes)
Measurement methods: NIOSH 2018, 2538, 3507 OSHA 68
Physical description: Colorless liquid or gas (above 69°F) with a pungent, fruity odor.
Incompatibilities and reactivities: Strong oxidizers, acids, bases, alcohols, ammonia & amines, phenols, ketones, HCN, H2S [Note: Prolonged contact with air may cause formation of peroxides that may explode and burst containers; easily undergoes polymerization.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose, throat; eye, skin burns; derm; conj; cough; CNS depres; delayed pulm edema; in animals: kidney, repro, terato effects; [carc] TO: Eyes, skin, resp sys, kidneys, CNS, repro sys [in animals: nasal cancer]
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9da42cf1ff60194bcce0ad4ec5c57730280bc5150214d3637f3ee59a2a38ed02',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0002-acetic-acid','Acetic acid','September 2007, third printing','Publication 2005-149, PDF page 32',NULL,'64-19-7','Acetic acid',NULL,'NIOSH 1603 OSHA ID186SG','Acetic acid (aqueous), Ethanoic acid, Glacial acetic acid (pure compound), Methanecarboxylic acid [Note: Can be found in concentrations of 5-8% in vinegar.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 32.
Formula: CH3COOH
RTECS: AF1225000
IDLH: 50 ppm
Exposure limits: NIOSH REL: TWA 10 ppm (25 mg/m3) OSHA PEL: TWA 10 ppm (25 mg/m3) ST 15 ppm (37 mg/m3)
Measurement methods: NIOSH 1603 OSHA ID186SG
Physical description: Colorless liquid or crystals with a sour, vinegar-like odor. [Note: Pure compound is a solid below 62°F. Often used in an aqueous solution.]
Incompatibilities and reactivities: Strong oxidizers (especially chromic acid, sodium peroxide & nitric acid), strong caustics [Note: Corrosive to metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, nose, throat; eye, skin burns; skin sens; dental erosion; black skin, hyperkeratosis; conj, lac; phar edema, chronic bron TO: Eyes, skin, resp sys, teeth
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 2','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','82477c5e1622988182e877416ea7b11654f2441fa3ae9083431390919866da3f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0003-acetic-anhydride','Acetic anhydride','September 2007, third printing','Publication 2005-149, PDF page 33',NULL,'108-24-7','Acetic anhydride',NULL,'NIOSH 3506 OSHA 82, 102','Acetic acid anhydride, Acetic oxide, Acetyl oxide, Ethanoic anhydride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 33.
Formula: (CH3CO)2O
RTECS: AK1925000
IDLH: 200 ppm
Exposure limits: NIOSH REL: C 5 ppm (20 mg/m3) OSHA PEL†: TWA 5 ppm (20 mg/m3)
Measurement methods: NIOSH 3506 OSHA 82, 102
Physical description: Colorless liquid with a strong, pungent, vinegar-like odor.
Incompatibilities and reactivities: Water, alcohols, strong oxidizers (especially chromic acid), amines, strong caustics [Note: Corrosive to iron, steel & other metals. Reacts with water to form acetic acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Conj, lac, corn edema, opac, photo; nasal, phar irrit; cough, dysp, bron; skin burns, vesic, sens derm TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8e3ecab2f04f74a3ead80f76b6a362397b65f2b7733c85022e1474e07b6e6b68',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0004-acetone','Acetone','September 2007, third printing','Publication 2005-149, PDF page 33',NULL,'67-64-1','Acetone',NULL,'NIOSH 1300, 2555, 3800 OSHA 69','Dimethyl ketone, Ketone propane, 2-Propanone','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 33.
Formula: (CH3)2CO
RTECS: AL3150000
IDLH: 2500 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 250 ppm (590 mg/m3) OSHA PEL†: TWA 1000 ppm (2400 mg/m3)
Measurement methods: NIOSH 1300, 2555, 3800 OSHA 69
Physical description: Colorless liquid with a fragrant, mint-like odor.
Incompatibilities and reactivities: Oxidizers, acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose, throat; head, dizz, CNS depres; derm TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 3','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','145d32d14373e94825ac0036ef49f75ea1e29259b7675aace66f4ff9d7ae3f7f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0005-acetone-cyanohydrin','Acetone cyanohydrin','September 2007, third printing','Publication 2005-149, PDF page 34',NULL,'75-86-5','Acetone cyanohydrin',NULL,'NIOSH 2506','Cyanohydrin-2-propanone, 2-Cyano-2-propanol, α-Hydroxyisobutyronitrile, 2-Hydroxy-2-methyl-propionitrile, 2-Methyllactonitrile','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 34.
Formula: CH3C(OH)CNCH3
RTECS: OD9275000
IDLH: N.D.
Exposure limits: NIOSH REL: C 1 ppm (4 mg/m3) [15-minute] OSHA PEL: none
Measurement methods: NIOSH 2506
Physical description: Colorless liquid with a faint odor of bitter almond. [Note: Forms cyanide in the body.]
Incompatibilities and reactivities: Sulfuric acid, caustics [Note: Slowly decomposes to acetone & HCN at room temperatures; rate is accelerated by an increase in pH, water content, or temperature.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; dizz, lass, head, conf, convuls; liver, kidney inj; pulm edema, asphy TO: Eyes, skin, resp sys, CNS, CVS, liver, kidneys, GI tract
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3e874b475195e297ca690fd85e11017d88e5f65db411e9d84838dd22144d002a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0006-acetonitrile','Acetonitrile','September 2007, third printing','Publication 2005-149, PDF page 34',NULL,'75-05-8','Acetonitrile',NULL,'NIOSH 1606','Cyanomethane, Ethyl nitrile, Methyl cyanide [Note: Forms cyanide in the body.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 34.
Formula: CH3CN
RTECS: AL7700000
IDLH: 500 ppm
Exposure limits: NIOSH REL: TWA 20 ppm (34 mg/m3) OSHA PEL†: TWA 40 ppm (70 mg/m3)
Measurement methods: NIOSH 1606
Physical description: Colorless liquid with an aromatic odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit nose, throat; asphy; nau, vomit; chest pain; lass; stupor, convuls; in animals: liver, kidney damage TO: Resp sys, CVS, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 4','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','eda89ecfbba6379b3bfe75a7678223a2a435347c19c44609e004291deecfe599',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0007-2-acetylaminofluorene','2-Acetylaminofluorene','September 2007, third printing','Publication 2005-149, PDF page 35',NULL,'53-96-3','2-Acetylaminofluorene',NULL,'None available','AAF, 2-AAF, 2-Acetaminofluorene, N-Acetyl-2-aminofluorene, FAA, 2-FAA, 2-Fluorenylacetamide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 35.
Formula: C15H13NO
RTECS: AB9450000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: [1910.1014] See Appendix B
Measurement methods: None available
Physical description: Tan, crystalline powder.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Reduced function of liver, kidneys, bladder, pancreas; [carc] TO: Liver, bladder, kidneys, pancreas, skin [in animals: tumors of the liver, bladder, lungs, skin & pancreas]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f3b7941bb9f917a6d8ab5d3d0aba2331fb299fc374cbca0d1db3d8d690b39d93',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0008-acetylene','Acetylene','September 2007, third printing','Publication 2005-149, PDF page 35',NULL,'74-86-2','Acetylene',NULL,'NIOSH Acetylene Criteria Document','Ethine, Ethyne [Note: A compressed gas used in the welding & cutting of metals.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 35.
Formula: HC≡CH
RTECS: AO9600000
IDLH: N.D.
Exposure limits: NIOSH REL: C 2500 ppm (2662 mg/m3) OSHA PEL: none
Measurement methods: NIOSH Acetylene Criteria Document
Physical description: Colorless gas with a faint, ethereal odor. [Note: Commercial grade has a garlic-like odor. Shipped under pressure dissolved in acetone.]
Incompatibilities and reactivities: Zinc; oxygen & other oxidizing agents such as halogens [Note: Forms explosive acetylide compounds with copper, mercury, silver & brasses (containing more than 66% copper).]
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Head, dizz; asphy; liquid: frostbite TO: CNS, resp sys
First aid: Eye: Frostbite Skin: Frostbite Breath: Fresh air 5','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9747d5971dc860527c861cf396378c636c8d19f1994fdc2e0331869b137b98be',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0009-acetylene-tetrabromide','Acetylene tetrabromide','September 2007, third printing','Publication 2005-149, PDF page 36',NULL,'79-27-6','Acetylene tetrabromide',NULL,'NIOSH 2003','Symmetrical tetrabromoethane, TBE, Tetrabromoacetylene, Tetrabromoethane, 1,1,2,2-Tetrabromoethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 36.
Formula: CHBr2CHBr2
RTECS: KI8225000
IDLH: 8 ppm
Exposure limits: NIOSH REL: See Appendix D OSHA PEL: TWA 1 ppm (14 mg/m3)
Measurement methods: NIOSH 2003
Physical description: Pale-yellow liquid with a pungent odor similar to camphor or iodoform. [Note: A solid below 32°F.]
Incompatibilities and reactivities: Strong caustics; hot iron; reducing metals such as aluminum, magnesium, and zinc
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose; anor, nau; head; abdom pain; jaun; leucyt; CNS depres TO: Eyes, resp sys, liver, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','22dcae25bac0326784e735f77e66060b5a7d5456b9dd7ef6d31f1098b60a6a62',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0010-acetylsalicylic-acid','Acetylsalicylic acid','September 2007, third printing','Publication 2005-149, PDF page 36',NULL,'50-78-2','Acetylsalicylic acid',NULL,'NIOSH 0500','o-Acetoxybenzoic acid, 2-Acetoxybenzoic acid, Aspirin','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 36.
Formula: CH3COOC6H4COOH
RTECS: VO0700000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 0500
Physical description: Odorless, colorless to white, crystal-line powder. [aspirin] [Note: Develops the vinegar-like odor of acetic acid on contact with moisture.]
Incompatibilities and reactivities: Solutions of alkali hydroxides or carbonates, strong oxidizers, moisture [Note: Slowly hydrolyzes in moist air to salicyclic & acetic acids.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; incr blood clotting time; nau, vomit; liver, kidney inj TO: Eyes, skin, resp sys, blood, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed 6','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9235a32b9c2c0372d7168ae095d2d9bb2431bf1176370aeaffdb92a91948dc9a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0011-acrolein','Acrolein','September 2007, third printing','Publication 2005-149, PDF page 37',NULL,'107-02-8','Acrolein',NULL,'NIOSH 2501 OSHA 52','Acraldehyde, Acrylaldehyde, Acrylic aldehyde, Allyl aldehyde, Propenal, 2-Propenal','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 37.
Formula: CH2=CHCHO
RTECS: AS1050000
IDLH: 2 ppm
Exposure limits: NIOSH REL: TWA 0.1 ppm (0.25 mg/m3) ST 0.3 ppm (0.8 mg/m3) See Appendix C (Aldehydes) OSHA PEL†: TWA 0.1 ppm (0.25 mg/m3)
Measurement methods: NIOSH 2501 OSHA 52
Physical description: Colorless or yellow liquid with a piercing, disagreeable odor.
Incompatibilities and reactivities: Oxidizers, acids, alkalis, ammonia, amines [Note: Polymerizes readily unless inhibited--usually with hydroquinone. May form shock-sensitive peroxides over time.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; decr pulm func; delayed pulm edema; chronic resp disease TO: Eyes, skin, resp sys, heart
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','36054cc45c649280242801aa9fc70d93198e4c40279e1146e4e6bde22711105a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0012-acrylamide','Acrylamide','September 2007, third printing','Publication 2005-149, PDF page 37',NULL,'79-06-1','Acrylamide',NULL,'OSHA 21, PV2004','Acrylamide monomer, Acrylic amide, Propenamide, 2-Propenamide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 37.
Formula: CH2=CHCONH2
RTECS: AS3325000
IDLH: Ca [60 mg/m3]
Exposure limits: NIOSH REL: Ca TWA 0.03 mg/m3 [skin] See Appendix A OSHA PEL†: TWA 0.3 mg/m3 [skin]
Measurement methods: OSHA 21, PV2004
Physical description: White crystalline, odorless solid.
Incompatibilities and reactivities: Strong oxidizers [Note: May polymerize violently upon melting.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; ataxia, numb limbs, pares; musc weak; absent deep tendon reflex; hand sweat; lass, drow; repro effects; [carc] TO: Eyes, skin, CNS, PNS, repro sys [in animals: tumors of the lungs, testes, thyroid & adrenal glands]
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 7','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0549032642f70032b453a427230cbe09eb7a611bdc6b053422d6e5d4e2332eed',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0013-acrylic-acid','Acrylic acid','September 2007, third printing','Publication 2005-149, PDF page 38',NULL,'79-10-7','Acrylic acid',NULL,'OSHA 28, PV2005','Acroleic acid, Aqueous acrylic acid (technical grade is 94%), Ethylenecarboxylic acid, Glacial acrylic acid (98% in aqueous solution), 2-Propenoic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 38.
Formula: CH2=CHCOOH
RTECS: AS4375000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 2 ppm (6 mg/m3) [skin] OSHA PEL†: none
Measurement methods: OSHA 28, PV2005
Physical description: Colorless liquid or solid (below 55°F) with a distinctive, acrid odor. [Note: Shipped with an inhibitor (e.g., hydroquinone) since it readily polymerizes.]
Incompatibilities and reactivities: Oxidizers, amines, alkalis, ammonium hydroxide, chloro-sulfonic acid, oleum, ethylene diamine, ethyleneimine, 2-aminoethanol [Note: Corrosive to many metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; eye, skin burns; skin sens; in animals: lung, liver, kidney inj TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f3e8f47fe1f417b09994516fcaa02aa493930d0a32b2273990071e2e47a4dc1f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0014-acrylonitrile','Acrylonitrile','September 2007, third printing','Publication 2005-149, PDF page 38',NULL,'107-13-1','Acrylonitrile',NULL,'NIOSH 1604 OSHA 37','Acrylonitrile monomer, AN, Cyanoethylene, Propenenitrile, 2-Propenenitrile, VCN, Vinyl cyanide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 38.
Formula: CH2=CHCN
RTECS: AT5250000
IDLH: Ca [85 ppm]
Exposure limits: NIOSH REL: Ca TWA 1 ppm C 10 ppm [15-minute] [skin] See Appendix A OSHA PEL: [1910.1045] TWA 2 ppm C 10 ppm [15-minute] [skin]
Measurement methods: NIOSH 1604 OSHA 37
Physical description: Colorless to pale-yellow liquid with an unpleasant odor. [Note: Odor can only be detected above the PEL.]
Incompatibilities and reactivities: Strong oxidizers, acids & alkalis; bromine; amines [Note: Unless inhibited (usually with methylhydroquinone), may polymerize spontaneously or when heated or in presence of strong alkali. Attacks copper.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; asphy; head; sneez; nau, vomit; lass, dizz; skin vesic; scaling derm; [carc] TO: Eyes, skin, CVS, liver, kidneys, CNS [brain tumors, lung & bowel cancer]
First aid: Eye: Irr immed Skin: Water wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e34ec247ca64f9d3c4148477f3b11b640a996895583ae9440e26e59e0d9f2644',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0015-adiponitrile','Adiponitrile','September 2007, third printing','Publication 2005-149, PDF page 39',NULL,'111-69-3','Adiponitrile',NULL,'NIOSH Nitriles Criteria Document','1,4-Dicyanobutane, Hexanedinitrile, Tetramethylene cyanide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 39.
Formula: NC(CH2)4CN
RTECS: AV2625000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 4 ppm (18 mg/m3) OSHA PEL: none
Measurement methods: NIOSH Nitriles Criteria Document
Physical description: Water-white, practically odorless, oily liquid. [Note: A solid below 34°F. Forms cyanide in the body.]
Incompatibilities and reactivities: Oxidizers (e.g., perchlorates, nitrates), strong acids (e.g., sulfuric acid) [Note: Decomposes above 194°F, forming hydrogen cyanide.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; head, dizz, lass, conf, convuls; blurred vision; dysp; abdom pain, nau, vomit TO: Eyes, skin, resp sys, CNS, CVS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','59176fa61230a0971ee38920676197b410d5f0a892ce8f34b126c2024adf0bb1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0016-aldrin','Aldrin','September 2007, third printing','Publication 2005-149, PDF page 39',NULL,'309-00-2','Aldrin',NULL,'NIOSH 5502','HHDN, Octalene, 1,2,3,4,10,10-Hexachloro-1,4,4a,5,8,8a-hexahydro-endo-1,4-exo-5,8-dimethanonaphthalene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 39.
Formula: C12H8Cl6
RTECS: IO2100000
IDLH: Ca [25 mg/m3]
Exposure limits: NIOSH REL: Ca TWA 0.25 mg/m3 [skin] See Appendix A OSHA PEL: TWA 0.25 mg/m3 [skin]
Measurement methods: NIOSH 5502
Physical description: Colorless to dark-brown crystalline solid with a mild chemical odor. [Note: Formerly used as an insecticide.]
Incompatibilities and reactivities: Concentrated mineral acids, active metals, acid catalysts, acid oxidizing agents, phenol
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Head, dizz; nau, vomit, mal; myoclonic jerks of limbs; clonic, tonic convuls; coma; hema, azotemia; [carc] TO: CNS, liver, kidneys, skin [in animals: tumors of the lungs, liver, thyroid & adrenal glands]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 9','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7f6768399587facf0f098a17f8fab4f3a4be013d9b2ff589cf1dd09fa31062da',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0017-allyl-alcohol','Allyl alcohol','September 2007, third printing','Publication 2005-149, PDF page 40',NULL,'107-18-6','Allyl alcohol',NULL,'NIOSH 1402, 1405','AA, Allylic alcohol, Propenol, 1-Propen-3-ol, 2-Propenol, Vinyl carbinol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 40.
Formula: CH2=CHCH2OH
RTECS: BA5075000
IDLH: 20 ppm
Exposure limits: NIOSH REL: TWA 2 ppm (5 mg/m3) ST 4 ppm (10 mg/m3) [skin] OSHA PEL†: TWA 2 ppm (5 mg/m3) [skin]
Measurement methods: NIOSH 1402, 1405
Physical description: Colorless liquid with a pungent, mustard-like odor.
Incompatibilities and reactivities: Strong oxidizers, acids, carbon tetrachloride [Note: Polymerization may be caused by elevated temperatures, oxidizers, or peroxides.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Eye irrit, tissue damage; irrit upper resp sys, skin; pulm edema TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9efce3891c4ace430394276585a7eb58117cd89a21fe28d6626e28992842ef1f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0018-allyl-chloride','Allyl chloride','September 2007, third printing','Publication 2005-149, PDF page 40',NULL,'107-05-1','Allyl chloride',NULL,'NIOSH 1000 OSHA 7','3-Chloropropene, 1-Chloro-2-propene, 3-Chloropropylene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 40.
Formula: CH2=CHCH2Cl
RTECS: UC7350000
IDLH: 250 ppm
Exposure limits: NIOSH REL: TWA 1 ppm (3 mg/m3) ST 2 ppm (6 mg/m3) OSHA PEL†: TWA 1 ppm (3 mg/m3)
Measurement methods: NIOSH 1000 OSHA 7
Physical description: Colorless, brown, yellow, or purple liquid with a pungent, unpleasant odor.
Incompatibilities and reactivities: Strong oxidizers, acids, amines, iron & aluminum chlorides, magnesium, zinc
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, muc memb; pulm edema; in animals: liver, kidney inj TO: Eyes, skin, resp sys, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 10','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f846202ba5064fec61b2e131d6c77605de045cf359e748abbe2c0619d634216c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0019-allyl-glycidyl-ether','Allyl glycidyl ether','September 2007, third printing','Publication 2005-149, PDF page 41',NULL,'106-92-3','Allyl glycidyl ether',NULL,'NIOSH 2545','AGE, 1-Allyloxy-2,3-epoxypropane, Glycidyl allyl ether, [(2-Propenyloxy)methyl] oxirane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 41.
Formula: C6H10O2
RTECS: RR0875000
IDLH: 50 ppm
Exposure limits: NIOSH REL: TWA 5 ppm (22 mg/m3) [skin] ST 10 ppm (44 mg/m3) OSHA PEL†: C 10 ppm (45 mg/m3)
Measurement methods: NIOSH 2545
Physical description: Colorless liquid with a pleasant odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, resp sys; derm; pulm edema; narco; possible hemato, repro effects TO: Eyes, skin, resp sys, blood, repro sys
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','fb35ce8aabf55a22a880b3767278c0d21a39d51fde851a42aff80ba060c499ca',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0020-allyl-propyl-disulfide','Allyl propyl disulfide','September 2007, third printing','Publication 2005-149, PDF page 41',NULL,'2179-59-1','Allyl propyl disulfide',NULL,'OSHA PV2086','4,5-Dithia-1-octene, Onion oil, 2-Propenyl propyl disulfide, Propyl allyl disulfide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 41.
Formula: H2C=CHCH2S2CH2CH2CH3
RTECS: JO0350000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 2 ppm (12 mg/m3) ST 3 ppm (18 mg/m3) OSHA PEL†: TWA 2 ppm (12 mg/m3)
Measurement methods: OSHA PV2086
Physical description: Pale-yellow liquid with a strong & irritating onion-like odor. [Note: The chief volatile component of onion oil.]
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose, resp sys; lac TO: Eyes, resp sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 11','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d30c035a1480079bc661b94f5e851e123db1d2f19c52cb8e5e5a15b3af309f09',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0021-alumina','α-Alumina','September 2007, third printing','Publication 2005-149, PDF page 42',NULL,'1344-28-1','α-Alumina',NULL,'NIOSH 0500, 0600 OSHA ID109SG, ID198SG','Alumina, Aluminum oxide, Aluminum trioxide [Note: α-Alumina is the main component of technical grade alumina. Corundum is natural Al2O3. Emery is an impure crystalline variety of Al2O3.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 42.
Formula: Al2O3
RTECS: BD1200000
IDLH: N.D.
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600 OSHA ID109SG, ID198SG
Physical description: White, odorless, crystalline powder.
Incompatibilities and reactivities: Chlorine trifluoride, hot chlorinated rubber, acids, oxidizers [Note: Hydrogen gas may be formed when finely divided iron contacts moisture during crushing & milling operations.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Blot/brush away Breath: Fresh air Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f537c805a4250af2f0d5788100e4ba26e47d307d3f483785da7fb5c8ffb02fac',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0022-aluminum','Aluminum','September 2007, third printing','Publication 2005-149, PDF page 42',NULL,'7429-90-5','Aluminum',NULL,'NIOSH 7013, 7300, 7301, 7303 OSHA ID121','Aluminium, Aluminum metal, Aluminum powder, Elemental aluminum','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 42.
Formula: Al
RTECS: BD0330000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 7013, 7300, 7301, 7303 OSHA ID121
Physical description: Silvery-white, malleable, ductile, odorless metal.
Incompatibilities and reactivities: Strong oxidizers & acids, halogenated hydrocarbons [Note: Corrodes in contact with acids & other metals. Ignition may occur if powders are mixed with halogens, carbon disulfide, or methyl chloride.]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, resp sys TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Breath: Fresh air 12','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3d6580f6c6d9f76fff8aecbcacc6f96ec9b9a245abb7465d04a44443b0ee1e76',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0023-aluminum-pyro-powders-and-welding-fumes-as-al','Aluminum (pyro powders and welding fumes, as Al)','September 2007, third printing','Publication 2005-149, PDF page 43',NULL,NULL,'Aluminum (pyro powders and welding fumes, as Al)',NULL,'NIOSH 7300, 7301, 7303','Synonyms vary depending upon the specific aluminum compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 43.
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 7300, 7301, 7303
Physical description: Appearance and odor vary depending upon the specific aluminum compound.
Incompatibilities and reactivities: Varies
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit skin, resp sys; pulm fib TO: Skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c69f4a018e9fe606754faba782825bc40a71938f179e8e3c2ef29b6fd56e060c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0024-aluminum-soluble-salts-and-alkyls-as-al','Aluminum (soluble salts and alkyls, as Al)','September 2007, third printing','Publication 2005-149, PDF page 43',NULL,NULL,'Aluminum (soluble salts and alkyls, as Al)',NULL,'NIOSH 7013, 7300, 7301, 7303 OSHA ID121','Synonyms vary depending upon the specific aluminum compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 43.
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 2 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 7013, 7300, 7301, 7303 OSHA ID121
Physical description: Appearance and odor vary depending upon the specific aluminum compound.
Incompatibilities and reactivities: Varies
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit skin, resp sys; skin burns TO: Skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 13','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b0144f6a86c40914e78d20e79e49dd57cae008a4242cc24330934f35ea74e657',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0025-4-aminodiphenyl','4-Aminodiphenyl','September 2007, third printing','Publication 2005-149, PDF page 44',NULL,'92-67-1','4-Aminodiphenyl',NULL,'NIOSH P&CAM269 (II-4) OSHA 93','4-Aminobiphenyl, p-Aminobiphenyl, p-Aminodiphenyl, 4-Phenylaniline','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 44.
Formula: C6H5C6H4NH2
RTECS: DU8925000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: [1910.1011] See Appendix B
Measurement methods: NIOSH P&CAM269 (II-4) OSHA 93
Physical description: Colorless crystals with a floral odor. [Note: Turns purple on contact with air.]
Incompatibilities and reactivities: Oxidized by air
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Head, dizz; drow, dysp; ataxia, lass; methemo; urinary burning; acute hemorrhagic cystitis; [carc] TO: Bladder, skin [bladder cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ecd64f49b2204d8c3de61eea74d6090f37684c65bdbd8dc901c4be4dd8053878',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0026-2-aminopyridine','2-Aminopyridine','September 2007, third printing','Publication 2005-149, PDF page 44',NULL,'504-29-0','2-Aminopyridine',NULL,'NIOSH S158 (II-4)','α-Aminopyridine, α-Pyridylamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 44.
Formula: NH2C5H4N
RTECS: US1575000
IDLH: 5 ppm
Exposure limits: NIOSH REL: TWA 0.5 ppm (2 mg/m3) OSHA PEL: TWA 0.5 ppm (2 mg/m3)
Measurement methods: NIOSH S158 (II-4)
Physical description: White powder, leaflets, or crystals with a characteristic odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose, throat; head, dizz; excitement; nau; high BP; resp distress; lass; convuls; stupor TO: CNS, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 14','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4b58df89d2a32d5aad13caaa1c98cb9a2bebe963c07baed0ec4c593b65f2cbd3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0027-amitrole','Amitrole','September 2007, third printing','Publication 2005-149, PDF page 45',NULL,'61-82-5','Amitrole',NULL,'NIOSH 0500 OSHA PV2006','Aminotriazole; 3-Aminotriazole; 2-Amino-1,3,4-triazole; 3-Amino-1,2,4-triazole','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 45.
Formula: C2H4N4
RTECS: XZ3850000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca OSHA PEL†: none TWA 0.2 mg/m3 See Appendix A
Measurement methods: NIOSH 0500 OSHA PV2006
Physical description: Colorless to white, crystalline powder. [herbicide] [Note: Odorless when pure.]
Incompatibilities and reactivities: Light (decomposes), strong oxidizers [Note: Corrosive to iron, aluminum & copper.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin; dysp, musc spasms, ataxia, anor, salv, incr body temperature; lass, skin dryness, depres (thyroid func suppression) TO: Eyes, skin, thyroid [in animals: liver, thyroid & pituitary gland tumors]
First aid: Eye: Irr immed Skin: Water wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b23120096e64bebd81a6536a901e18fabb8ab9bd6478bf38792ded3860e38e62',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0028-ammonia','Ammonia','September 2007, third printing','Publication 2005-149, PDF page 45',NULL,'7664-41-7','Ammonia',NULL,'NIOSH 3800, 6015, 6016 OSHA ID188','Anhydrous ammonia, Aqua ammonia, Aqueous ammonia [Note: Often used in an aqueous solution.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 45.
Formula: NH3
RTECS: BO0875000
IDLH: 300 ppm
Exposure limits: NIOSH REL: TWA 25 ppm (18 mg/m3) OSHA PEL†: TWA 50 ppm (35 mg/m3) ST 35 ppm (27 mg/m3)
Measurement methods: NIOSH 3800, 6015, 6016 OSHA ID188
Physical description: Colorless gas with a pungent, suffocating odor. [Note: Shipped as a liquefied compressed gas. Easily liquefied under pressure.]
Incompatibilities and reactivities: Strong oxidizers, acids, halogens, salts of silver & zinc [Note: Corrosive to copper & galvanized surfaces.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing (solution), Con (solution/liquid) SY: Irrit eyes, nose, throat; dysp, wheez, chest pain; pulm edema; pink frothy sputum; skin burns, vesic; liquid: frostbite TO: Eyes, skin, resp sys
First aid: Eye: Irr immed (solution/liquid) Skin: Water flush immed (solution/liquid) Breath: Resp support Swallow: Medical attention immed (solution) 15','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','fa81835b93b07472f3a974920491b3c0a39a3ab1abce334b4f637ee810c09ec2',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0029-ammonium-chloride-fume','Ammonium chloride fume','September 2007, third printing','Publication 2005-149, PDF page 46',NULL,'12125-02-9','Ammonium chloride fume',NULL,'OSHA ID188','Ammonium chloride, Ammonium muriate fume, Sal ammoniac fume','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 46.
Formula: NH4Cl
RTECS: BP4550000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 ST 20 mg/m3 OSHA PEL†: none
Measurement methods: OSHA ID188
Physical description: Finely divided, odorless, white particulate dispersed in air.
Incompatibilities and reactivities: Alkalis & their carbonates, lead & silver salts, strong oxidizers, ammonium nitrate, potassium chlorate, bromine trifluoride [Note: Corrodes most metals at high (i.e., fire) temperatures.]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, resp sys; cough, dysp, pulm sens TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2e3a3d3e208d69b56ea50774bf27f1d30acf24b4f9810756fdfcd492508c1ad2',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0030-ammonium-sulfamate','Ammonium sulfamate','September 2007, third printing','Publication 2005-149, PDF page 46',NULL,'7773-06-0','Ammonium sulfamate',NULL,'NIOSH S348 (II-5)','Ammate herbicide, Ammonium amidosulfonate, AMS, Monoammonium salt of sulfamic acid, Sulfamate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 46.
Formula: NH4OSO2NH2
RTECS: WO6125000
IDLH: 1500 mg/m3
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH S348 (II-5)
Physical description: Colorless to white crystalline, odorless solid. [herbicide]
Incompatibilities and reactivities: Acids, hot water [Note: Elevated temperatures cause a highly exothermic reaction with water.]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, nose, throat; cough, dysp TO: Eyes, resp sys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed 16','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','787998c9e6e9d8089391c2a51d560c69bd9ea6688cb8d75d12ef2920ceca10bc',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0031-n-amyl-acetate','n-Amyl acetate','September 2007, third printing','Publication 2005-149, PDF page 47',NULL,'628-63-7','n-Amyl acetate',NULL,'NIOSH 1450, 2549 OSHA 7','Amyl acetic ester, Amyl acetic ether, 1-Pentanol acetate, Pentyl ester of acetic acid, Primary amyl acetate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 47.
Formula: CH3COO[CH2]4CH3
RTECS: AJ9250000
IDLH: 1000 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (525 mg/m3) OSHA PEL: TWA 100 ppm (525 mg/m3)
Measurement methods: NIOSH 1450, 2549 OSHA 7
Physical description: Colorless liquid with a persistent banana-like odor.
Incompatibilities and reactivities: Nitrates; strong oxidizers, alkalis & acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose; derm; possible CNS depres, narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','49d47dc6d79a347003f66ffec30f4c2861e5e8163c94eff5614cfcd0861623d2',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0032-sec-amyl-acetate','sec-Amyl acetate','September 2007, third printing','Publication 2005-149, PDF page 47',NULL,'626-38-0','sec-Amyl acetate',NULL,'NIOSH 1450, 2549 OSHA 7','1-Methylbutyl acetate, 2-Pentanol acetate, 2-Pentyl ester of acetic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 47.
Formula: CH3COOCH(CH3)C3H7
RTECS: AJ2100000
IDLH: 1000 ppm
Exposure limits: NIOSH REL: TWA 125 ppm (650 mg/m3) OSHA PEL: TWA 125 ppm (650 mg/m3)
Measurement methods: NIOSH 1450, 2549 OSHA 7
Physical description: Colorless liquid with a mild odor.
Incompatibilities and reactivities: Nitrates; strong oxidizers, alkalis & acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose; narco; derm; possible kidney, liver inj; possible CNS depres TO: Eyes, skin, resp sys, kidneys, liver, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed 17','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','73ac2174cf684e7d3af57b9af0c918ee27a3dc90051921257e15d36246a3faae',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0033-aniline-and-homologs','Aniline (and homologs)','September 2007, third printing','Publication 2005-149, PDF page 48',NULL,'62-53-3','Aniline (and homologs)',NULL,'NIOSH 2002, 2017, 8317 OSHA PV2079','Aminobenzene, Aniline oil, Benzenamine, Phenylamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 48.
Formula: C6H5NH2
RTECS: BW6650000
IDLH: Ca [100 ppm]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL†: TWA 5 ppm (19 mg/m3) [skin]
Measurement methods: NIOSH 2002, 2017, 8317 OSHA PV2079
Physical description: Colorless to brown, oily liquid with an aromatic amine-like odor. [Note: A solid below 21°F.]
Incompatibilities and reactivities: Strong oxidizers, strong acids, toluene diisocyanate, alkalis
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Head, lass, dizz; cyan; ataxia; dysp on effort; tacar; irrit eyes; methemo; cirr; [carc] TO: Blood, CVS, eyes, liver, kidneys, resp sys [bladder cancer]
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6cad805eced014d55f202ec33b7218695eec2a5b243d41a6ba2f3c76892833f6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0034-o-anisidine','o-Anisidine','September 2007, third printing','Publication 2005-149, PDF page 48',NULL,'90-04-0','o-Anisidine',NULL,'NIOSH 2514','ortho-Aminoanisole, 2-Anisidine, o-Methoxyaniline [Note: o-Anisidine has been used as a basis for many dyes.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 48.
Formula: NH2C6H4OCH3
RTECS: BZ5410000
IDLH: Ca [50 mg/m3]
Exposure limits: NIOSH REL: Ca 0.5 mg/m3 [skin] See Appendix A OSHA PEL: TWA 0.5 mg/m3 [skin]
Measurement methods: NIOSH 2514
Physical description: Red or yellow, oily liquid with an amine-like odor. [Note: A solid below 41°F.]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Head, dizz; cyan; RBC Heinz bodies; [carc] TO: Blood, kidneys, liver, CVS, CNS [in animals: tumors of the thyroid gland, bladder & kidneys]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 18','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','86f1655713abbcbff2767953e1bac39ce4e301e7ee1f60dffc7a3e06315c80a6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0035-p-anisidine','p-Anisidine','September 2007, third printing','Publication 2005-149, PDF page 49',NULL,'104-94-9','p-Anisidine',NULL,'NIOSH 2514','para-Aminoanisole, 4-Anisidine, p-Methoxyaniline','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 49.
Formula: NH2C6H4OCH3
RTECS: BZ5450000
IDLH: 50 mg/m3
Exposure limits: NIOSH REL: TWA 0.5 mg/m3 [skin] OSHA PEL: TWA 0.5 mg/m3 [skin]
Measurement methods: NIOSH 2514
Physical description: Yellow to brown, crystalline solid with an amine-like odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Head, dizz; cyan; RBC Heinz bodies TO: Blood, kidneys, liver, CVS, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','88bab6845cf2b7117e106cd55a77bad82f140ef0e63886d81c59e98abf928715',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0036-antimony','Antimony','September 2007, third printing','Publication 2005-149, PDF page 49',NULL,'7440-36-0','Antimony',NULL,'NIOSH 7301, 7303, P&CAM 261 (II-4) OSHA ID121, ID125G, ID206','Antimony metal, Antimony powder, Stibium','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 49.
Formula: Sb
RTECS: CC4025000
IDLH: 50 mg/m3 (as Sb)
Exposure limits: NIOSH REL*: TWA 0.5 mg/m3 OSHA PEL*: TWA 0.5 mg/m3 [*Note: The REL and PEL also apply to other antimony compounds (as Sb).]
Measurement methods: NIOSH 7301, 7303, P&CAM 261 (II-4) OSHA ID121, ID125G, ID206
Physical description: Silver-white, lustrous, hard, brittle solid; scale-like crystals; or a dark-gray, lustrous powder.
Incompatibilities and reactivities: Strong oxidizers, acids, halogenated acids [Note: Stibine is formed when antimony is exposed to nascent (freshly formed) hydrogen.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat, mouth; cough; dizz; head; nau, vomit, diarr; stomach cramps; insom; anor; unable to smell properly TO: Eyes, skin, resp sys, CVS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 19','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','21339598694b2b2d1e9ec021f600e450f66de07bbd307a7bc36d04b13bb7638f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0037-antu','ANTU','September 2007, third printing','Publication 2005-149, PDF page 50',NULL,'86-88-4','ANTU',NULL,'NIOSH S276 (II-5)','α-Naphthyl thiocarbamide, 1-Naphthyl thiourea, α-Naphthyl thiourea','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 50.
Formula: C10H7NHC(NH2)S
RTECS: YT9275000
IDLH: 100 mg/m3
Exposure limits: NIOSH REL: TWA 0.3 mg/m3 OSHA PEL: TWA 0.3 mg/m3
Measurement methods: NIOSH S276 (II-5)
Physical description: White crystalline or gray, odorless powder. [rodenticide]
Incompatibilities and reactivities: Strong oxidizers, silver nitrate
Exposure routes, symptoms, and target organs: ER: Inh, Ing SY: After ingestion of large doses: vomit, dysp, cyan, coarse pulm rales; liver damage TO: Resp sys, blood, liver
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','eb8c2e8389b51dc6d07eded0530b7ab62bf2875dfda9c7ea9d25fbc5c162877d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0038-arsenic-inorganic-compounds-as-as','Arsenic (inorganic compounds, as As)','September 2007, third printing','Publication 2005-149, PDF page 50',NULL,'7440-38-2','Arsenic (inorganic compounds, as As)',NULL,'NIOSH 7300, 7301, 7303, 9102, 7900 OSHA ID105','Arsenic metal: Arsenia Other synonyms vary depending upon the specific As compound. [Note: OSHA considers “Inorganic Arsenic” to mean copper acetoarsenite & all inorganic compounds containing arsenic except ARSINE.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 50.
Formula: As (metal)
RTECS: CG0525000
IDLH: Ca [5 mg/m3 (as As)]
Exposure limits: NIOSH REL: Ca C 0.002 mg/m3 [15-minute] See Appendix A OSHA PEL: [1910.1018] TWA 0.010 mg/m3
Measurement methods: NIOSH 7300, 7301, 7303, 9102, 7900 OSHA ID105
Physical description: Metal: Silver-gray or tin-white, brittle, odorless solid.
Incompatibilities and reactivities: Strong oxidizers, bromine azide [Note: Hydrogen gas can react with inorganic arsenic to form the highly toxic gas arsine.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Con, Ing SY: Ulceration of nasal septum, derm, GI disturbances, peri neur, resp irrit, hyperpig of skin, [carc] TO: Liver, kidneys, skin, lungs, lymphatic sys [lung & lymphatic cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 20','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f1590d460b1a92e1d693a92e38c324ba54526ff60a3bcde17621b041548ba849',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0039-arsenic-organic-compounds-as-as','Arsenic (organic compounds, as As)','September 2007, third printing','Publication 2005-149, PDF page 51',NULL,NULL,'Arsenic (organic compounds, as As)',NULL,'NIOSH 5022','Synonyms vary depending upon the specific organic arsenic compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 51.
IDLH: N.D.
Exposure limits: NIOSH REL: none OSHA PEL: TWA 0.5 mg/m3
Measurement methods: NIOSH 5022
Physical description: Appearance and odor vary depending upon the specific organic arsenic compound.
Incompatibilities and reactivities: Varies
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: irrit skin, possible derm; resp distress; diarr; kidney damage; musc tremor, convuls; possible GI tract, repro effects; possible liver damage TO: Skin, resp sys, kidneys, CNS, liver, GI tract, repro sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','959a3616ceca4b8cde6c1175f71589cf023c5db2568d849807009d39198ba7aa',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0040-arsine','Arsine','September 2007, third printing','Publication 2005-149, PDF page 51',NULL,'7784-42-1','Arsine',NULL,'NIOSH 6001 OSHA ID105','Arsenic hydride, Arsenic trihydride, Arseniuretted hydrogen, Arsenous hydride, Hydrogen arsenide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 51.
Formula: AsH3
RTECS: CG6475000
IDLH: Ca [3 ppm]
Exposure limits: NIOSH REL: Ca C 0.002 mg/m3 [15-minute] See Appendix A OSHA PEL: TWA 0.05 ppm (0.2 mg/m3)
Measurement methods: NIOSH 6001 OSHA ID105
Physical description: Colorless gas with a mild, garlic-like odor. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Strong oxidizers, chlorine, nitric acid [Note: Decomposes above 446°F. There is a high potential for the generation of arsine gas when inorganic arsenic is exposed to nascent (freshly formed) hydrogen.]
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Head, mal, lass, dizz; dysp; abdom, back pain; nau, vomit; bronze skin; hema; jaun; peri neur; liquid: frostbite; [carc] TO: Blood, kidneys, liver [lung & lymphatic cancer]
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support 21','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e93ea526d9d899f02c31691ec41b23f5f2740d74bb8e35ea1c59497fa9c19d61',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0041-asbestos','Asbestos','September 2007, third printing','Publication 2005-149, PDF page 52',NULL,'1332-21-4','Asbestos',NULL,'NIOSH 7400, 7402 OSHA ID160, ID191','Actinolite, Actinolite asbestos, Amosite (cummingtonite-grunerite), Anthophyllite, Anthophyllite asbestos, Chrysotile, Crocidolite (Riebeckite), Tremolite, Tremolite asbestos','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 52.
Formula: Hydrated mineral silicates
RTECS: CI6475000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A See Appendix C OSHA PEL: [1910.1001] [1926.1101] See Appendix C
Measurement methods: NIOSH 7400, 7402 OSHA ID160, ID191
Physical description: White or greenish (chrysotile), blue (crocidolite), or gray-green (amosite) fibrous, odorless solids.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Asbestosis (chronic exposure): dysp, interstitial fib, restricted pulm function, finger clubbing; irrit eyes; [carc] TO: Resp sys, eyes [lung cancer]
First aid: Eye: Irr immed Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','53d762b23d703dba4fc1f9dc3a0c457d5d3ba95267b314d72a2ff4a8e4de1fa1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0042-asphalt-fumes','Asphalt fumes','September 2007, third printing','Publication 2005-149, PDF page 52',NULL,'8052-42-4','Asphalt fumes',NULL,'NIOSH 5042','Asphalt: Asphaltum, Bitumen (European term), Petroleum asphalt, Petroleum bitumen, Road asphalt, Roofing asphalt','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 52.
RTECS: CI9900000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca C 5 mg/m3 [15-minute] See Appendix A See Appendix C OSHA PEL: none
Measurement methods: NIOSH 5042
Physical description: Fumes generated during the production or application of asphalt (a dark-brown to black cement-like substance manufactured by the vacuum distillation of crude petroleum oil).
Incompatibilities and reactivities: None reported [Note: Asphalt becomes molten at about 200°F.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Con SY: Irrit eyes, resp sys; [carc] TO: Eyes, resp sys [in animals: skin tumors]
First aid: Eye: Irr immed Breath: Resp support 22','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','033108085e8be86ef24ef85cea49b3bb0ffd03d99c25fd26c9266eaadbddb6a0',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0043-atrazine','Atrazine','September 2007, third printing','Publication 2005-149, PDF page 53',NULL,'1912-24-9','Atrazine',NULL,'NIOSH 5602, 8315','2-Chloro-4-ethylamino-6-isopropylamino-s-triazine; 6-Chloro-N-ethyl-N''-(1-methylethyl)-1,3,5-triazine-2,4-diamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 53.
Formula: C8H14ClN5
RTECS: XY5600000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 5602, 8315
Physical description: Colorless or white, odorless, crystalline powder. [herbicide]
Incompatibilities and reactivities: Strong acids, strong bases
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin; derm, sens skin; dysp, lass, inco, salv; hypothermia; liver inj TO: Eyes, skin, resp sys, CNS, liver
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b8a58a888bf691b9787c762b5086d4eb5efcc68013bd110eebee957b61fc0117',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0044-azinphos-methyl','Azinphos-methyl','September 2007, third printing','Publication 2005-149, PDF page 53',NULL,'86-50-0','Azinphos-methyl',NULL,'NIOSH 5600 OSHA PV2087','O,O-Dimethyl-S-4-oxo-1,2,3-benzotriazin-3(4H)-ylmethyl phosphorodithioate; Guthion®; Methyl azinphos','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 53.
Formula: C10H12O3PS2N3 [(CH3O)2P(S)SCH2(N3C7H4O)]
RTECS: TE1925000
IDLH: 10 mg/m3
Exposure limits: NIOSH REL: TWA 0.2 mg/m3 [skin] OSHA PEL: TWA 0.2 mg/m3 [skin]
Measurement methods: NIOSH 5600 OSHA PV2087
Physical description: Colorless crystals or a brown, waxy solid. [insecticide]
Incompatibilities and reactivities: Strong oxidizers, acids
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Miosis; ache eyes; blurred vision, lac, rhin; head; chest tight, wheez, lar spasm; salv; cyan; anor; nau, vomit, diarr; sweat; twitch, para, convuls; low BP, card irreg TO: Resp sys, CNS, CVS, blood chol
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 23','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9f2478c5230d0a2de024f823c838874472e9d36f15aa518c4fde08e265de41ea',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0045-barium-chloride-as-ba','Barium chloride (as Ba)','September 2007, third printing','Publication 2005-149, PDF page 54',NULL,'10361-37-2','Barium chloride (as Ba)',NULL,'NIOSH 7056, 7303 OSHA ID121','Barium dichloride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 54.
Formula: BaCl2
RTECS: CQ8750000
IDLH: 50 mg/m3 (as Ba)
Exposure limits: NIOSH REL*: TWA 0.5 mg/m3 OSHA PEL*: TWA 0.5 mg/m3 [*Note: The REL and PEL also apply to other soluble barium compounds (as Ba) except Barium sulfate.]
Measurement methods: NIOSH 7056, 7303 OSHA ID121
Physical description: White, odorless solid.
Incompatibilities and reactivities: Acids, oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; skin burns; gastroenteritis; musc spasm; slow pulse, extrasystoles; hypokalemia TO: Eyes, skin, resp sys, heart, CNS
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed B','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a3ae862556f9535c3ec776a7bc9a80b514b41ed9f3f4d29b0266d3468fe6933d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0046-barium-nitrate-as-ba','Barium nitrate (as Ba)','September 2007, third printing','Publication 2005-149, PDF page 54',NULL,'10022-31-8','Barium nitrate (as Ba)',NULL,'NIOSH 7056 OSHA ID121','Barium dinitrate, Barium(II) nitrate (1:2), Barium salt of nitric acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 54.
Formula: Ba(NO3)2
RTECS: CQ9625000
IDLH: 50 mg/m3 (as Ba)
Exposure limits: NIOSH REL*: TWA 0.5 mg/m3 OSHA PEL*: TWA 0.5 mg/m3 [*Note: The REL and PEL also apply to other soluble barium compounds (as Ba) except Barium sulfate.]
Measurement methods: NIOSH 7056 OSHA ID121
Physical description: White, odorless solid.
Incompatibilities and reactivities: Acids, oxidizers, aluminum-magnesium alloys, (barium dioxide + zinc) [Note: Contact with combustible material may cause fire.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; skin burns; gastroenteritis; musc spasm; slow pulse, extrasystoles; hypokalemia TO: Eyes, skin, resp sys, heart, CNS
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 24','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','37ab9443c8bd2569eec06d8c1c009f783981ecee4421213806cb9b141cdf460f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0047-barium-sulfate','Barium sulfate','September 2007, third printing','Publication 2005-149, PDF page 55',NULL,'7727-43-7','Barium sulfate',NULL,'NIOSH 0500, 0600','Artificial barite, Barite, Barium salt of sulfuric acid, Barytes (natural)','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 55.
Formula: BaSO4
RTECS: CR0600000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: White or yellowish, odorless powder.
Incompatibilities and reactivities: Phosphorus, aluminum [Note: Aluminum in the presence of heat can cause an explosion.]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, nose, upper resp sys; benign pneumoconiosis (baritosis) TO: Eyes, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed B','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c05d49b21f4d37d997f5a410f3ce0fba311f110509ad038512610979426b2cd5',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0048-benomyl','Benomyl','September 2007, third printing','Publication 2005-149, PDF page 55',NULL,'17804-35-2','Benomyl',NULL,'NIOSH 0500, 0600 OSHA PV2107','Methyl 1-(butylcarbamoyl)-2-benzimidazolecarbamate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 55.
Formula: C14H18N4O3
RTECS: DD6475000
IDLH: N.D.
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600 OSHA PV2107
Physical description: White crystalline solid with a faint, acrid odor. [fungicide] [Note: Decomposes without melting above 572°F.]
Incompatibilities and reactivities: Heat, strong acids, strong alkalis
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; skin sens; possible repro, terato effects TO: Eyes, skin, resp sys, repro sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 25','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5eb852d71c08ab20c1511b7184713b5508de7bc070e8c2ced99a373be7538362',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0049-benzene','Benzene','September 2007, third printing','Publication 2005-149, PDF page 56',NULL,'71-43-2','Benzene',NULL,'NIOSH 1500, 1501, 3700, 3800 OSHA 12, 1005','Benzol, Phenyl hydride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 56.
Formula: C6H6
RTECS: CY1400000
IDLH: Ca [500 ppm]
Exposure limits: NIOSH REL: Ca OSHA PEL: [1910.1028] TWA 0.1 ppm TWA 1 ppm ST 1 ppm ST 5 ppm See Appendix A See Appendix F
Measurement methods: NIOSH 1500, 1501, 3700, 3800 OSHA 12, 1005
Physical description: Colorless to light-yellow liquid with an aromatic odor. [Note: A solid below 42°F.]
Incompatibilities and reactivities: Strong oxidizers, many fluorides & perchlorates, nitric acid
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, resp sys; dizz; head, nau, staggered gait; anor, lass; derm; bone marrow depres; [carc] TO: Eyes, skin, resp sys, blood, CNS, bone marrow [leukemia]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed B','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','690a7567d92fd7bd7c2ef43b40678b85ff37c66fa43d75e9b1547a6516e2199c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0050-benzenethiol','Benzenethiol','September 2007, third printing','Publication 2005-149, PDF page 56',NULL,'108-98-5','Benzenethiol',NULL,'OSHA PV2075','Mercaptobenzene, Phenyl mercaptan, Thiophenol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 56.
Formula: C6H5SH
RTECS: DC0525000
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.1 ppm (0.5 mg/m3) [15-minute] OSHA PEL†: none
Measurement methods: OSHA PV2075
Physical description: Water-white liquid with an offensive, garlic-like odor. [Note: A solid below 5°F.]
Incompatibilities and reactivities: Strong acids & bases, calcium hypochlorite, alkali metals [Note: Oxidizes on exposure to air.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; derm; cyan; cough, wheez, dysp, pulm edema, pneu; head, dizz, CNS depres; nau, vomit; kidney, liver, spleen damage TO: Eyes, skin, resp sys, CNS, kidneys, liver, spleen
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 26','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','fc132ceb4c8787f6cdd0273291cad93ae50de39465c6d0b05fbc911e5a070ac8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0051-benzidine','Benzidine','September 2007, third printing','Publication 2005-149, PDF page 57',NULL,'92-87-5','Benzidine',NULL,'NIOSH 5509','Benzidine-based dyes; 4,4''-Bianiline; 4,4''-Biphenyldiamine; 1,1''-Biphenyl-4,4''-diamine; 4,4''-Diaminobiphenyl; p-Diaminodiphenyl [Note: Benzidine has been used as a basis for many dyes.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 57.
Formula: NH2C6H4C6H4NH2
RTECS: DC9625000
IDLH: Ca [N.D.] B
Exposure limits: NIOSH REL: Ca OSHA PEL: [1910.1010] See Appendix A See Appendix B See Appendix C See Appendix C
Measurement methods: NIOSH 5509
Physical description: Grayish-yellow, reddish-gray, or white crystalline powder. [Note: Darkens on exposure to air and light.] OSHA 65
Incompatibilities and reactivities: Red fuming nitric acid
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Hema; secondary anemia from hemolysis; acute cystitis; acute liver disorders; derm; painful, irreg urination; [carc] TO: Bladder, skin, kidneys, liver, blood [liver, kidney & bladder cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4ee9d8bdddf0cf3f1aef1c8d037a7a1164c7b36090242b25f34e8d6aef249e10',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0052-benzoyl-peroxide','Benzoyl peroxide','September 2007, third printing','Publication 2005-149, PDF page 57',NULL,'94-36-0','Benzoyl peroxide',NULL,'NIOSH 5009','Benzoperoxide, Dibenzoyl peroxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 57.
Formula: (C6H5CO)2O2
RTECS: DM8575000
IDLH: 1500 mg/m3
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL: TWA 5 mg/m3
Measurement methods: NIOSH 5009
Physical description: Colorless to white crystals or a granular powder with a faint, benzaldehyde-like odor.
Incompatibilities and reactivities: Combustible substances (wood, paper, etc.), acids, alkalis, alcohols, amines, ethers [Note: Containers may explode when heated. Extremely explosion-sensitive to shock, heat & friction.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; sens derm TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed 27','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','859b1489795aa37cc5c5f21dee0134c6233cad0c7cba143b47debf83ec635889',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0053-benzyl-chloride','Benzyl chloride','September 2007, third printing','Publication 2005-149, PDF page 58',NULL,'100-44-7','Benzyl chloride',NULL,'NIOSH 1003 OSHA 7','Chloromethylbenzene, α-Chlorotoluene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 58.
Formula: C6H5CH2Cl
RTECS: XS8925000
IDLH: 10 ppm
Exposure limits: NIOSH REL: C 1 ppm (5 mg/m3) [15-minute] OSHA PEL: TWA 1 ppm (5 mg/m3)
Measurement methods: NIOSH 1003 OSHA 7
Physical description: Colorless to slightly yellow liquid with a pungent, aromatic odor.
Incompatibilities and reactivities: Oxidizers, acids, copper, aluminum, magnesium, iron, zinc, tin [Note: Can polymerize when in contact with all common metals except nickel & lead. Hydrolyzes in H2O to benzyl alcohol.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose; lass; irrity; head; skin eruption; pulm edema TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed B','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e756294e828c59b7ed6405dcc18133f0b350b911738aa0d4bf33ae38ee3374c6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0054-beryllium-beryllium-compounds-as-be','Beryllium & beryllium compounds (as Be)','September 2007, third printing','Publication 2005-149, PDF page 58',NULL,'7440-41-7','Beryllium & beryllium compounds (as Be)',NULL,'NIOSH 7102, 7300, 7301, 7303, 9102 OSHA ID125G, ID206','Beryllium metal: Beryllium Other synonyms vary depending upon the specific beryllium compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 58.
Formula: Be (metal)
RTECS: DS1750000
IDLH: Ca [4 mg/m3 (as Be)]
Exposure limits: NIOSH REL: Ca Not to exceed 0.0005 mg/m3 See Appendix A OSHA PEL: TWA 0.002 mg/m3 C 0.005 mg/m3 0.025 mg/m3 [30-minute maximum peak]
Measurement methods: NIOSH 7102, 7300, 7301, 7303, 9102 OSHA ID125G, ID206
Physical description: Metal: A hard, brittle, gray-white solid.
Incompatibilities and reactivities: Acids, caustics, chlorinated hydrocarbons, oxidizers, molten lithium
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Berylliosis (chronic exposure): anor, low-wgt, lass, chest pain, cough, clubbing of fingers, cyan, pulm insufficiency; irrit eyes; derm; [carc] TO: Eyes, skin, resp sys [lung cancer]
First aid: Eye: Irr immed Breath: Fresh air 28','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','17ac106678b7e55625fc4e09ffed8ac58bf99cdace81e1790d634e7a175f8cf8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0055-bismuth-telluride-doped-with-selenium-sulfide-as-bi2te3','Bismuth telluride, doped with Selenium sulfide (as Bi2Te3)','September 2007, third printing','Publication 2005-149, PDF page 59',NULL,NULL,'Bismuth telluride, doped with Selenium sulfide (as Bi2Te3)',NULL,'NIOSH 0500 OSHA ID121','Doped bismuth sesquitelluride, Doped bismuth telluride, Doped bismuth tritelluride, Doped tellurobismuthite [Note: Doped with selenium sulfide. Commercial mix may contain 80% Bi2Te3, 20% stannous telluride, plus some tellurium.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 59.
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 0500 OSHA ID121
Physical description: Gray, crystalline solid that has been enhanced (doped) with a small amount of selenium sulfide (SeS). [Note: Doping alters the conductivity of a semiconductor.]
Incompatibilities and reactivities: Strong oxidizers, moisture
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, upper resp sys; garlic breath; in animals: pulm lesions (nonfibrotic) TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed B','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','dacdeb29b3c5bdf924f6f838dbf6d9a8487e07c183823501714c05681134b7a1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0056-bismuth-telluride-undoped','Bismuth telluride, undoped','September 2007, third printing','Publication 2005-149, PDF page 59',NULL,'1304-82-1','Bismuth telluride, undoped',NULL,'NIOSH 0500, 0600 OSHA ID121','Bismuth sesquitelluride, Bismuth telluride, Bismuth tritelluride, Tellurobismuthite','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 59.
Formula: Bi2Te3
RTECS: EB3110000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600 OSHA ID121
Physical description: Gray, crystalline solid.
Incompatibilities and reactivities: Strong oxidizers (e.g., bromine, chlorine, or fluorine), moisture, nitric acid (decomposes)
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, upper resp sys; garlic breath TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 29','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d54c2611c8f307f87994486994ffcf2fe272b1b1af08d2088769283de9bd9d40',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0057-borates-tetra-sodium-salts-anhydrous','Borates, tetra, sodium salts (Anhydrous)','September 2007, third printing','Publication 2005-149, PDF page 60',NULL,'1330-43-4','Borates, tetra, sodium salts (Anhydrous)',NULL,'NIOSH 0500 OSHA ID125G','Anhydrous borax, Borax dehydrated, Disodium salt of boric acid, Disodium tetrabromate, Fused borax, Sodium borate (anhydrous), Sodium tetraborate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 60.
Formula: Na2BB 4O7
RTECS: ED4588000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 0500 OSHA ID125G
Physical description: White to gray, odorless powder. [herbicide] [Note: Becomes opaque on exposure to air.]
Incompatibilities and reactivities: Moisture [Note: Forms partial hydrate in moist air.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; derm; epis; cough, dysp TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed B','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','19d921233acc5042e025f0f0e0c75b872030cd5c74f971b3253e9b4f1005f9d1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0058-borates-tetra-sodium-salts-decahydrate','Borates, tetra, sodium salts (Decahydrate)','September 2007, third printing','Publication 2005-149, PDF page 60',NULL,'1303-96-4','Borates, tetra, sodium salts (Decahydrate)',NULL,'NIOSH 0500 OSHA ID125G','Borax, Borax decahydrate, Sodium borate decahydrate, Sodium tetraborate decahydrate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 60.
Formula: Na2BB 4O7×10H2O
RTECS: VZ2275000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 0500 OSHA ID125G
Physical description: White, odorless, crystalline solid. [herbicide] [Note: Becomes anhydrous at 608°F.]
Incompatibilities and reactivities: Zirconium, strong acids, metallic salts
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; derm; epis; cough, dysp TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed 30','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6259579894e9ce7ab0a8d83548c448cb360b052953909aa1dd2645c390c6419c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0059-borates-tetra-sodium-salts-pentahydrate','Borates, tetra, sodium salts (Pentahydrate)','September 2007, third printing','Publication 2005-149, PDF page 61',NULL,'12179-04-3','Borates, tetra, sodium salts (Pentahydrate)',NULL,'NIOSH 0500 OSHA ID125G','Borax pentahydrate, Sodium borate pentahydrate, Sodium tetraborate pentahydrate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 61.
Formula: Na2BB 4O7×5H2O
RTECS: VZ2540000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 0500 OSHA ID125G
Physical description: Colorless or white, odorless crystals or free-flowing powder. [herbicide] [Note: Begins to lose water of hydration at 252°F.]
Incompatibilities and reactivities: None reported [Note: See the reactivities & incompatibilities reported for the related substance Borax decahydrate above.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; derm; epis; cough, dysp TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed B','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','57134f82fa15ce9696ba32edd49214c2158a967d2a8e9e0fd6c0c7121f0493a7',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0060-boron-oxide','Boron oxide','September 2007, third printing','Publication 2005-149, PDF page 61',NULL,'1303-86-2','Boron oxide',NULL,'NIOSH 0500','Boric anhydride, Boric oxide, Boron trioxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 61.
Formula: BB 2O3
RTECS: ED7900000
IDLH: 2000 mg/m3
Exposure limits: NIOSH REL: TWA 10 mg/m3 OSHA PEL†: TWA 15 mg/m3
Measurement methods: NIOSH 0500
Physical description: Colorless, semitransparent lumps or hard, white, odorless crystals.
Incompatibilities and reactivities: Water [Note: Reacts slowly with water to form boric acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; cough; conj; skin eryt TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Fresh air Swallow: Medical attention immed 31','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','82007eb26cf3b3d658867f25d2d86942828465ce6720c9d0510607d7306ebff9',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0061-boron-tribromide','Boron tribromide','September 2007, third printing','Publication 2005-149, PDF page 62',NULL,'10294-33-4','Boron tribromide',NULL,'None available','Boron bromide, Tribromoborane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 62.
Formula: BBr3
RTECS: ED7400000
IDLH: N.D.
Exposure limits: NIOSH REL: C 1 ppm (10 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless, fuming liquid with a sharp, irritating odor.
Incompatibilities and reactivities: Moisture, water, heat, potassium, sodium, alcohols [Note: Attacks metals, wood & rubber. Reacts with water to form boric acid and hydrogen bromide.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; eye, skin burns; dysp, pulm edema TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed B','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','264283cdbd0be8819d44db752ae12e679f8e6bc4923834cb1f23b9eb7251b6f5',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0062-boron-trifluoride','Boron trifluoride','September 2007, third printing','Publication 2005-149, PDF page 62',NULL,'7637-07-2','Boron trifluoride',NULL,'None available','Boron fluoride, Trifluoroborane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 62.
Formula: BF3
RTECS: ED2275000
IDLH: 25 ppm
Exposure limits: NIOSH REL: C 1 ppm (3 mg/m3) OSHA PEL: C 1 ppm (3 mg/m3)
Measurement methods: None available
Physical description: Colorless gas with a pungent, suffocating odor. [Note: Forms dense white fumes in moist air. Shipped as a nonliquefied compressed gas.]
Incompatibilities and reactivities: Alkali metals, calcium oxide [Note: Hydrolyzes in moist air or hot water to form boric acid, hydrogen fluoride & fluoboric acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, nose, resp sys; epis; eye, skin burns; in animals: pneu; kidney damage TO: Eyes, skin, resp sys, kidneys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support 32','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','85166daf3189c4a9a5b253b6b74b92f85c34f387809925d900788d5a3a53d258',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0063-bromacil','Bromacil','September 2007, third printing','Publication 2005-149, PDF page 63',NULL,'314-40-9','Bromacil',NULL,'NIOSH 0500','5-Bromo-3-sec-butyl-6-methyluracil, 5-Bromo-6-methyl-3-(1-methylpropyl)uracil','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 63.
Formula: C9H13BrN2O2
RTECS: YQ9100000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1 ppm (10 mg/m3) OSHA PEL†: none
Measurement methods: NIOSH 0500
Physical description: Odorless, colorless to white, crystalline solid. [herbicide] [Note: Commercially available as a wettable powder or in liquid formulations.]
Incompatibilities and reactivities: Strong acids (decomposes slowly), oxidizers, heat, sparks, open flames
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; in animals: thyroid inj TO: Eyes, skin, resp sys, thyroid
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed B','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','516bc839e26665067a8d88bb47706cd19d474048c91ef89c36621d4262467a01',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0064-bromine','Bromine','September 2007, third printing','Publication 2005-149, PDF page 63',NULL,'7726-95-6','Bromine',NULL,'NIOSH 6011 OSHA ID108','Molecular bromine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 63.
Formula: Br2
RTECS: EF9100000
IDLH: 3 ppm
Exposure limits: NIOSH REL: TWA 0.1 ppm (0.7 mg/m3) ST 0.3 ppm (2 mg/m3) OSHA PEL†: TWA 0.1 ppm (0.7 mg/m3)
Measurement methods: NIOSH 6011 OSHA ID108
Physical description: Dark reddish-brown, fuming liquid with suffocating, irritating fumes.
Incompatibilities and reactivities: Combustible organics (sawdust, wood, cotton, straw, etc.), aluminum, readily oxidizable materials, ammonia, hydrogen, acetylene, phosphorus, potassium, sodium [Note: Corrodes iron, steel, stainless steel & copper.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Dizz, head; lac, epis; cough, feeling of oppression, pulm edema, pneu; abdom pain, diarr; measle-like eruptions; eye, skin burns TO: Resp sys, eyes, CNS, skin
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 33','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','593daeb262cbfbabd38f5d47dbd81f0a4ea6d2d437d132fd107751ae35d355d0',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0065-bromine-pentafluoride','Bromine pentafluoride','September 2007, third printing','Publication 2005-149, PDF page 64',NULL,'7789-30-2','Bromine pentafluoride',NULL,'None available','Bromine fluoride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 64.
Formula: BrF5
RTECS: EF9350000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.1 ppm (0.7 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless to pale-yellow, fuming liquid with a pungent odor. [Note: A colorless gas above 105°F. Shipped as a compressed gas.]
Incompatibilities and reactivities: Acids, halogens, arsenic, selenium, sulfur, glass, organic materials, water [Note: Reacts with all elements except inert gases, nitrogen & oxygen.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; corn nec; skin burns; cough, dysp, pulm edema; liver, kidney inj TO: Eyes, skin, resp sys, liver, kidneys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','83b074f965d436291e5db982b740a69d804cc931c65a1c9a995e7d6051aa6cbc',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0066-bromoform','Bromoform','September 2007, third printing','Publication 2005-149, PDF page 64',NULL,'75-25-2','Bromoform',NULL,'NIOSH 1003 OSHA 7','Methyl tribromide, Tribromomethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 64.
Formula: CHBr3
RTECS: PB5600000
IDLH: 850 ppm
Exposure limits: NIOSH REL: TWA 0.5 ppm (5 mg/m3) [skin] OSHA PEL: TWA 0.5 ppm (5 mg/m3) [skin]
Measurement methods: NIOSH 1003 OSHA 7
Physical description: Colorless to yellow liquid with a chloroform-like odor. [Note: A solid below 47°F.]
Incompatibilities and reactivities: Lithium, sodium, potassium, calcium, aluminum, zinc, magnesium, strong caustics, acetone [Note: Gradually decomposes, acquiring yellow color; air & light accelerate decomposition.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; CNS depres; liver, kidney damage TO: Eyes, skin, resp sys, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed 34','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','807db797459106f40c528553a5450f352f512188e45ebc783a1621dce1dd5c67',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0067-1-3-butadiene','1,3-Butadiene','September 2007, third printing','Publication 2005-149, PDF page 65',NULL,'106-99-0','1,3-Butadiene',NULL,'NIOSH 1024 OSHA 56','Biethylene, Bivinyl, Butadiene, Divinyl, Erythrene, Vinylethylene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 65.
Formula: CH2=CHCH=CH2
RTECS: EI9275000
IDLH: Ca [2000 ppm] [10%LEL]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: [1910.1051] TWA 1 ppm ST 5 ppm
Measurement methods: NIOSH 1024 OSHA 56
Physical description: Colorless gas with a mild aromatic or gasoline-like odor. [Note: A liquid below 24°F. Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Phenol, chlorine dioxide, copper, crotonaldehyde [Note: May contain inhibitors (e.g., tributylcatechol) to prevent self-polymerization. May form explosive peroxides upon exposure to air.]
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Irrit eyes, nose, throat; drow, dizz; liquid: frostbite; terato, repro effects; [carc] TO: Eyes, resp sys, CNS, repro sys [hemato cancer]
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support B','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','68524888f6294063d0d8633340cd2ea734a50cba762d564645df9c2af09d7906',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0068-n-butane','n-Butane','September 2007, third printing','Publication 2005-149, PDF page 65',NULL,'106-97-8','n-Butane',NULL,'OSHA 56','normal-Butane, Butyl hydride, Diethyl, Methylethylmethane [Note: Also see specific listing for Isobutane.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 65.
Formula: CH3CH2CH2CH3
RTECS: EJ4200000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 800 ppm (1900 mg/m3) OSHA PEL†: none
Measurement methods: OSHA 56
Physical description: Colorless gas with a gasoline-like or natural gas odor. [Note: Shipped as a liquefied compressed gas. A liquid below 31°F.]
Incompatibilities and reactivities: Strong oxidizers (e.g., nitrates and perchlorates), chlorine, fluorine, (nickel carbonyl + oxygen)
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Drow, narco, asphy; liquid: frostbite TO: CNS
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support 35','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','dacfab13188342a7a07a41f4e3882dfeed2b4fad2d8ddb2309cf0af3e835adb2',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0069-2-butanone','2-Butanone','September 2007, third printing','Publication 2005-149, PDF page 66',NULL,'78-93-3','2-Butanone',NULL,'NIOSH 2500, 2555, 3800 OSHA 16, 84, 1004','Ethyl methyl ketone, MEK, Methyl acetone, Methyl ethyl ketone','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 66.
Formula: CH3COCH2CH3
RTECS: EL6475000
IDLH: 3000 ppm
Exposure limits: NIOSH REL: TWA 200 ppm (590 mg/m3) ST 300 ppm (885 mg/m3) OSHA PEL†: TWA 200 ppm (590 mg/m3)
Measurement methods: NIOSH 2500, 2555, 3800 OSHA 16, 84, 1004
Physical description: Colorless liquid with a moderately sharp, fragrant, mint- or acetone-like odor.
Incompatibilities and reactivities: Strong oxidizers, amines, ammonia, inorganic acids, caustics, isocyanates, pyridines
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose; head; dizz; vomit; derm TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water wash immed Breath: Fresh air Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7b0b2221d0b79f59e6fd67977dd7f2cf2a9aaf9169407f7911c12530af8f2f79',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0070-2-butoxyethanol','2-Butoxyethanol','September 2007, third printing','Publication 2005-149, PDF page 66',NULL,'111-76-2','2-Butoxyethanol',NULL,'NIOSH 1403 OSHA 83','Butyl Cellosolve®, Butyl oxitol, Dowanol® EB, EGBE, Ektasolve EB®, Ethylene glycol monobutyl ether, Jeffersol EB','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 66.
Formula: C4H9OCH2CH2OH
RTECS: KJ8575000
IDLH: 700 ppm
Exposure limits: NIOSH REL: TWA 5 ppm (24 mg/m3) [skin] OSHA PEL†: TWA 50 ppm (240 mg/m3) [skin]
Measurement methods: NIOSH 1403 OSHA 83
Physical description: Colorless liquid with a mild, ether-like odor.
Incompatibilities and reactivities: Strong oxidizers, strong caustics
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; hemolysis, hema; CNS depres, head; vomit TO: Eyes, skin, resp sys, CNS, hemato sys, blood, kidneys, liver, lymphoid sys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed 36','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','602e0738c71ae2f262fed0f295f815364d7268cb0fa79bebe4b55d6c485b35ee',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0071-2-butoxyethanol-acetate','2-Butoxyethanol acetate','September 2007, third printing','Publication 2005-149, PDF page 67',NULL,'112-07-2','2-Butoxyethanol acetate',NULL,'OSHA 83','2-Butoxyethyl acetate, Butyl Cellosolve® acetate, Butyl glycol acetate, EGBEA, Ektasolve EB® acetate, Ethylene glycol monobutyl ether acetate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 67.
Formula: C4H9O(CH2)2OCOCH3
RTECS: KJ8925000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 ppm (33 mg/m3) OSHA PEL: none
Measurement methods: OSHA 83
Physical description: Colorless liquid with a pleasant, sweet, fruity odor.
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; hemolysis, hema; CNS depres, head; vomit TO: Eyes, skin, resp sys, CNS, hemato sys, blood, kidneys, liver, lymphoid sys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed B','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2dd877b06486ca01148fad02971838308f8eb6ca85ff5ecbf4c6671f707d4075',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0072-n-butyl-acetate','n-Butyl acetate','September 2007, third printing','Publication 2005-149, PDF page 67',NULL,'123-86-4','n-Butyl acetate',NULL,'NIOSH 1450 OSHA 7','Butyl acetate, n-Butyl ester of acetic acid, Butyl ethanoate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 67.
Formula: CH3COO[CH2]3CH3
RTECS: AF7350000
IDLH: 1700 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 150 ppm (710 mg/m3) ST 200 ppm (950 mg/m3) OSHA PEL†: TWA 150 ppm (710 mg/m3)
Measurement methods: NIOSH 1450 OSHA 7
Physical description: Colorless liquid with a fruity odor.
Incompatibilities and reactivities: Nitrates; strong oxidizers, alkalis & acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; head, drow, narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed 37','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','721bbce68d434a20f19d4e97dc05dbf51cad42f104d452876868ab88f8dc90e4',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0073-sec-butyl-acetate','sec-Butyl acetate','September 2007, third printing','Publication 2005-149, PDF page 68',NULL,'105-46-4','sec-Butyl acetate',NULL,'NIOSH 1450 OSHA 7','sec-Butyl ester of acetic acid, 1-Methylpropyl acetate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 68.
Formula: CH3COOCH(CH3)CH2CH3
RTECS: AF7380000
IDLH: 1700 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 200 ppm (950 mg/m3) OSHA PEL: TWA 200 ppm (950 mg/m3)
Measurement methods: NIOSH 1450 OSHA 7
Physical description: Colorless liquid with a pleasant, fruity odor.
Incompatibilities and reactivities: Nitrates; strong oxidizers, alkalis & acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes; head; drow; dryness upper resp sys, skin; narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4f60548b5b191b055ae89d2575025614433653121a4b2ca7255dda9f1071d613',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0074-tert-butyl-acetate','tert-Butyl acetate','September 2007, third printing','Publication 2005-149, PDF page 68',NULL,'540-88-5','tert-Butyl acetate',NULL,'NIOSH 1450 OSHA 7','tert-Butyl ester of acetic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 68.
Formula: CH3COOC(CH3)3
RTECS: AF7400000
IDLH: 1500 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 200 ppm (950 mg/m3) OSHA PEL: TWA 200 ppm (950 mg/m3)
Measurement methods: NIOSH 1450 OSHA 7
Physical description: Colorless liquid with a fruity odor.
Incompatibilities and reactivities: Nitrates; strong oxidizers, alkalis & acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Itch, inflamm eyes; irrit upper resp tract; head; narco; derm TO: Resp sys, eyes, skin, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed 38','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7d52c596f8e7af3ac0f4e35497c117f6af9799021c97b87db5db62ec30e53cb0',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0075-butyl-acrylate','Butyl acrylate','September 2007, third printing','Publication 2005-149, PDF page 69',NULL,'141-32-2','Butyl acrylate',NULL,'OSHA PV2011','n-Butyl acrylate, Butyl ester of acrylic acid, Butyl-2-propenoate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 69.
Formula: CH2=CHCOOC4H9
RTECS: UD3150000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 ppm (55 mg/m3) OSHA PEL†: none
Measurement methods: OSHA PV2011
Physical description: Clear, colorless liquid with a strong, fruity odor. [Note: Highly reactive; may contain an inhibitor to prevent spontaneous polymerization.]
Incompatibilities and reactivities: Strong acids & alkalis, amines, halogens, hydrogen compounds, oxidizers, heat, flame, sunlight [Note: Polymerizes readily on heating.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, upper resp sys; sens derm; dysp TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed B','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a6d5cb5e688a035064467748753263cdcf4a6ced07fa20b1103a55b7b2002668',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0076-n-butyl-alcohol','n-Butyl alcohol','September 2007, third printing','Publication 2005-149, PDF page 69',NULL,'71-36-3','n-Butyl alcohol',NULL,'NIOSH 1401, 1405 OSHA 7','1-Butanol, n-Butanol, Butyl alcohol, 1-Hydroxybutane, n-Propyl carbinol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 69.
Formula: CH3CH2CH2CH2OH
RTECS: EO1400000
IDLH: 1400 ppm [10%LEL]
Exposure limits: NIOSH REL: C 50 ppm (150 mg/m3) [skin] OSHA PEL†: TWA 100 ppm (300 mg/m3)
Measurement methods: NIOSH 1401, 1405 OSHA 7
Physical description: Colorless liquid with a strong, characteristic, mildly alcoholic odor.
Incompatibilities and reactivities: Strong oxidizers, strong mineral acids, alkali metals, halogens
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose, throat; head, dizz, drow; corn inflamm, blurred vision, lac, photo; derm; possible auditory nerve damage, hearing loss; CNS depres TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed 39','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5c56132644a14cd323cbf568dcde004005b5fe7769b991dbb8e719430d1da432',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0077-sec-butyl-alcohol','sec-Butyl alcohol','September 2007, third printing','Publication 2005-149, PDF page 70',NULL,'78-92-2','sec-Butyl alcohol',NULL,'NIOSH 1401, 1405 OSHA 7','2-Butanol, Butylene hydrate, 2-Hydroxybutane, Methyl ethyl carbinol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 70.
Formula: CH3CH(OH)CH2CH3
RTECS: EO1750000
IDLH: 2000 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (305 mg/m3) ST 150 ppm (455 mg/m3) OSHA PEL†: TWA 150 ppm (450 mg/m3)
Measurement methods: NIOSH 1401, 1405 OSHA 7
Physical description: Colorless liquid with a strong, pleasant odor.
Incompatibilities and reactivities: Strong oxidizers, organic peroxides, perchloric & permonosulfuric acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','1557652a74150da6f0b73cb9632e4b56bb4dbde36316b24bfcf77923fbfd4bd4',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0078-tert-butyl-alcohol','tert-Butyl alcohol','September 2007, third printing','Publication 2005-149, PDF page 70',NULL,'75-65-0','tert-Butyl alcohol',NULL,'NIOSH 1400 OSHA 7','2-Methyl-2-propanol, Trimethyl carbinol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 70.
Formula: (CH3)3COH
RTECS: EO1925000
IDLH: 1600 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (300 mg/m3) ST 150 ppm (450 mg/m3) OSHA PEL†: TWA 100 ppm (300 mg/m3)
Measurement methods: NIOSH 1400 OSHA 7
Physical description: Colorless solid or liquid (above 77°F) with a camphor-like odor. [Note: Often used in aqueous solutions.]
Incompatibilities and reactivities: Strong mineral acids, strong hydrochloric acid, oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; drow, narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed 40','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','04c0891eddee450c26e144fe72fc54636bca6636af4bf58250dc4e549842c25d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0079-n-butylamine','n-Butylamine','September 2007, third printing','Publication 2005-149, PDF page 71',NULL,'109-73-9','n-Butylamine',NULL,'NIOSH 2012','1-Aminobutane, Butylamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 71.
Formula: CH3CH2CH2CH2NH2
RTECS: EO2975000
IDLH: 300 ppm
Exposure limits: NIOSH REL: C 5 ppm (15 mg/m3) [skin] OSHA PEL: C 5 ppm (15 mg/m3) [skin]
Measurement methods: NIOSH 2012
Physical description: Colorless liquid with a fishy, ammonia-like odor.
Incompatibilities and reactivities: Strong oxidizers, strong acids [Note: May corrode some metals in presence of water.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; head; skin flush, burns TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed B','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bd74c4058dd27545216b3f2d82d11a97ef3c2c28dde9f3835855bb1cb3900bf2',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0080-tert-butyl-chromate','tert-Butyl chromate','September 2007, third printing','Publication 2005-149, PDF page 71',NULL,'1189-85-1','tert-Butyl chromate',NULL,'NIOSH 7604 OSHA ID103, ID215','di-tert-Butyl ester of chromic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 71.
Formula: [(CH3)3CO]2CrO2
RTECS: GB2900000
IDLH: Ca [15 mg/m3 {as Cr(VI)}]
Exposure limits: NIOSH REL: Ca TWA 0.001 mg Cr(VI)/m3 See Appendix A See Appendix C OSHA PEL: TWA 0.005 mg CrO3/m3 [skin] See Appendix C
Measurement methods: NIOSH 7604 OSHA ID103, ID215
Physical description: Liquid. [Note: Solidifies at 32-23°F.]
Incompatibilities and reactivities: Reducing agents, moisture, acids, alcohols, hydrazine, combustible materials
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; eye, skin burns; drow, musc weak; skin ulcers; lung changes; [carc] TO: Eyes, skin, resp sys, CNS [lung cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 41','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','1615b715cc227340d166fda15ed35d48595b88eb2564a206dcb6ac8303942f4a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0081-n-butyl-glycidyl-ether','n-Butyl glycidyl ether','September 2007, third printing','Publication 2005-149, PDF page 72',NULL,'2426-08-6','n-Butyl glycidyl ether',NULL,'NIOSH 1616 OSHA 7','BGE; 1,2-Epoxy-3-butoxypropane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 72.
Formula: C7H14O2
RTECS: TX4200000
IDLH: 250 ppm
Exposure limits: NIOSH REL: C 5.6 ppm (30 mg/m3) [15-minute] OSHA PEL†: TWA 50 ppm (270 mg/m3)
Measurement methods: NIOSH 1616 OSHA 7
Physical description: Colorless liquid with an irritating odor.
Incompatibilities and reactivities: Strong oxidizers, strong caustics
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose; skin sens; narco; possible hemato effects; CNS depres TO: Eyes, skin, resp sys, CNS, blood
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed B','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0a5540dc98cf8b2eec87937e1062957f7ee70f7cd318b1dcbe9571f577d8e7d3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0082-n-butyl-lactate','n-Butyl lactate','September 2007, third printing','Publication 2005-149, PDF page 72',NULL,'138-22-7','n-Butyl lactate',NULL,'None available','Butyl ester of 2-hydroxypropanoic acid, Butyl ester of lactic acid, Butyl lactate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 72.
Formula: CH3CH(OH)COOC4H9
RTECS: OD4025000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 ppm (25 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Clear, colorless to white liquid with a mild, transient odor.
Incompatibilities and reactivities: Strong acids & bases, strong oxidizers, heat, sparks, open flames
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; drow, head, CNS depres; nau, vomit TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 42','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','19a4e17bc157b4cb0ce2a6a1eb7ff8e4f5345747e974f2ff953668d02bfd8cc7',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0083-n-butyl-mercaptan','n-Butyl mercaptan','September 2007, third printing','Publication 2005-149, PDF page 73',NULL,'109-79-5','n-Butyl mercaptan',NULL,'NIOSH 2525, 2542','Butanethiol, 1-Butanethiol, n-Butanethiol, 1-Mercaptobutane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 73.
Formula: CH3CH2CH2CH2SH
RTECS: EK6300000
IDLH: 500 ppm
Exposure limits: NIOSH REL: C 0.5 ppm (1.8 mg/m3) [15-minute] OSHA PEL†: TWA 10 ppm (35 mg/m3)
Measurement methods: NIOSH 2525, 2542
Physical description: Colorless liquid with a strong, garlic-, cabbage-, or skunk-like odor.
Incompatibilities and reactivities: Strong oxidizers (such as dry bleaches), acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin; musc weak, mal, sweat, nau, vomit, head, conf; in animals: narco, inco, lass; cyan, pulm irrit; liver, kidney damage TO: Eyes, skin, resp sys, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed B','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3f09a61b57ae3c0b18ba779547dfb719a87a7602b3046effd729e35151f70a4d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0084-o-sec-butylphenol','o-sec-Butylphenol','September 2007, third printing','Publication 2005-149, PDF page 73',NULL,'89-72-5','o-sec-Butylphenol',NULL,'None available','2-sec-Butylphenol; 2-(1-Methylpropyl)phenol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 73.
Formula: CH3CH2CH(CH3)C6H4OH
RTECS: SJ8920000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 ppm (30 mg/m3) [skin] OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless liquid or solid (below 61°F).
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; skin burns TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed 43','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0673f6e63fa6fbc2029f18f574208c53d830106c05a7b3c1329a6b25555b2fab',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0085-p-tert-butyltoluene','p-tert-Butyltoluene','September 2007, third printing','Publication 2005-149, PDF page 74',NULL,'98-51-1','p-tert-Butyltoluene',NULL,'NIOSH 1501 OSHA 7','4-tert-Butyltoluene, 1-Methyl-4-tert-butylbenzene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 74.
Formula: (CH3)3CC6H4CH3
RTECS: XS8400000
IDLH: 100 ppm
Exposure limits: NIOSH REL: TWA 10 ppm (60 mg/m3) ST 20 ppm (120 mg/m3) OSHA PEL†: TWA 10 ppm (60 mg/m3)
Measurement methods: NIOSH 1501 OSHA 7
Physical description: Colorless liquid with a distinct aromatic odor, somewhat like gasoline.
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin; dry nose, throat; head; low BP, tacar, abnor CVS stress; CNS, hemato depres; metallic taste; liver, kidney inj TO: Eyes, skin, resp sys, CVS, CNS, bone marrow, liver, kidneys
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7a43fec6ba81dfb71775b099000f9f29f7c8c7c4c331d7a50f4f287a7a1f8f7a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0086-n-butyronitrile','n-Butyronitrile','September 2007, third printing','Publication 2005-149, PDF page 74',NULL,'109-74-0','n-Butyronitrile',NULL,'NIOSH 1606 (adapt)','Butanenitrile, Butyronitrile, 1-Cyanopropane, Propyl cyanide, n-Propyl cyanide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 74.
Formula: CH3CH2CH2CN
RTECS: ET8750000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 8 ppm (22 mg/m3) OSHA PEL: none
Measurement methods: NIOSH 1606 (adapt)
Physical description: Colorless liquid with a sharp, suffocating odor. [Note: Forms cyanide in the body.]
Incompatibilities and reactivities: Strong oxidizers & reducing agents, strong acids & bases
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; head, dizz, lass, conf, convuls; dysp; abdom pain, nau, vomit TO: Eyes, skin, resp sys, CNS, CVS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 44','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9b49444728df243446847114aef2ff917f455950a74aef3b8b23c6c48c5ce799',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0087-cadmium-dust-as-cd','Cadmium dust (as Cd)','September 2007, third printing','Publication 2005-149, PDF page 75',NULL,'7440-43-9','Cadmium dust (as Cd)',NULL,'NIOSH 7048, 7300, 7301, 7303, 9102 OSHA ID121, ID125G, ID189, ID206','Cadmium metal: Cadmium Other synonyms vary depending upon the specific cadmium compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 75.
Formula: Cd (metal)
RTECS: EU9800000
IDLH: Ca [9 mg/m3 (as Cd)]
Exposure limits: NIOSH REL*: Ca See Appendix A OSHA PEL*: [1910.1027] TWA 0.005 mg/m3 [*Note: The REL and PEL apply to all Cadmium compounds (as Cd).]
Measurement methods: NIOSH 7048, 7300, 7301, 7303, 9102 OSHA ID121, ID125G, ID189, ID206
Physical description: Metal: Silver-white, blue-tinged lustrous, odorless solid.
Incompatibilities and reactivities: Strong oxidizers; elemental sulfur, selenium & tellurium
Exposure routes, symptoms, and target organs: ER: Inh, Ing SY: Pulm edema, dysp, cough, chest tight, subs pain; head; chills, musc aches; nau, vomit, diarr; anos, emphy, prot, mild anemia; [carc] TO: Resp sys, kidneys, prostate, blood [prostatic & lung cancer]
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','82332f828b5de152dfe2cdb40791e904538667f3c6a32cd9db90719a8f8d4f8c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0088-cadmium-fume-as-cd','Cadmium fume (as Cd)','September 2007, third printing','Publication 2005-149, PDF page 75',NULL,'1306-19-0','Cadmium fume (as Cd)',NULL,'NIOSH 7048, 7300, 7301, 7303 OSHA ID121, ID125G, ID189, ID206','CdO: Cadmium monoxide, Cadmium oxide fume Cd: Cadmium','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 75.
Formula: CdO/Cd
RTECS: EV1930000
IDLH: Ca [9 mg/m3 (as Cd)]
Exposure limits: NIOSH REL*: Ca See Appendix A OSHA PEL*: [1910.1027] TWA 0.005 mg/m3 [*Note: The REL and PEL apply to all Cadmium compounds (as Cd).]
Measurement methods: NIOSH 7048, 7300, 7301, 7303 OSHA ID121, ID125G, ID189, ID206
Physical description: Odorless, yellow-brown, finely divided particulate dispersed in air. [Note: See listing for Cadmium dust for properties of Cd.]
Incompatibilities and reactivities: Not applicable
Exposure routes, symptoms, and target organs: ER: Inh SY: Pulm edema, dysp, cough, chest tight, subs pain; head; chills, musc aches; nau, vomit, diarr; emphy, prot, anos, mild anemia; [carc] TO: Resp sys, kidneys, blood [prostatic & lung cancer]
First aid: Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','1c0de62214b04e1b1b229bc3d5c3f333bab031c1ee96f52daf5b6a7dab5b077e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0089-calcium-arsenate-as-as','Calcium arsenate (as As)','September 2007, third printing','Publication 2005-149, PDF page 76',NULL,'7778-44-1','Calcium arsenate (as As)',NULL,'NIOSH 7900 OSHA ID105','Calcium salt (2:3) of arsenic acid, Cucumber dust, Tricalcium arsenate, Tricalcium ortho-arsenate [Note: Also see specific listing for Arsenic (inorganic compounds, as As).]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 76.
Formula: Ca3(AsO4)2
RTECS: CG0830000
IDLH: Ca [5 mg/m3 (as As)]
Exposure limits: NIOSH REL: Ca C 0.002 mg/m3 [15-minute] See Appendix A OSHA PEL: [1910.1018] TWA 0.010 mg/m3
Measurement methods: NIOSH 7900 OSHA ID105
Physical description: Colorless to white, odorless solid. [insecticide/herbicide]
Incompatibilities and reactivities: None reported [Note: Produces toxic fumes of arsenic when heated to decomposition.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Lass; GI dist; peri neur; skin hyperpig, palmar planter hyperkeratoses; derm; [carc]; in animals: liver damage TO: Eyes, resp sys, liver, skin, CNS, lymphatic sys [lymphatic & lung cancer]
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b27559118bec346dcc8a5616d536bb17074f1f49c994dd1727ba9df53f74c84e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0090-calcium-carbonate','Calcium carbonate','September 2007, third printing','Publication 2005-149, PDF page 76',NULL,'471-34-1; 1317-65-3','Calcium carbonate',NULL,'NIOSH 7020, 7303 OSHA ID121','Calcium salt of carbonic acid [Note: Occurs in nature as as limestone, chalk, marble, dolomite, aragonite, calcite & oyster shells.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 76.
Formula: CaCO3
RTECS: EV9580000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 7020, 7303 OSHA ID121
Physical description: White, odorless powder or colorless crystals.
Incompatibilities and reactivities: Acids, alum, ammonium salts, mercury & hydrogen, fluorine, magnesium
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, resp sys; cough TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Fresh air 46','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0d5472121ddf6d6d904713517dbc3cc6150cf9a9dffb7129349c1e823920fbf3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0091-calcium-cyanamide','Calcium cyanamide','September 2007, third printing','Publication 2005-149, PDF page 77',NULL,'156-62-7','Calcium cyanamide',NULL,'NIOSH 0500','Calcium carbimide, Cyanamide, Lime nitrogen, Nitrogen lime [Note: Cyanamide is also a synonym for Hydrogen cyanamide, NH2CN.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 77.
Formula: CaCN2
RTECS: GS6000000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.5 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 0500
Physical description: Colorless, gray, or black crystals or powder. [fertilizer] [Note: Commercial grades may contain calcium carbide.]
Incompatibilities and reactivities: Water [Note: May polymerize in water or alkaline solutions to dicyanamide. Decomposes in water to form acetylene & ammonia.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; head, dizz, rapid breath, low BP, nau, vomit; skin burns, sens; cough; Antabuse-like effects TO: Eyes, skin, resp sys, vasomotor sys
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','89a6bfa73306006a379cde7abc344d931763c9a4e1fda3882490b56e89202ec6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0092-calcium-hydroxide','Calcium hydroxide','September 2007, third printing','Publication 2005-149, PDF page 77',NULL,'1305-62-0','Calcium hydroxide',NULL,'NIOSH 7020 OSHA ID121','Calcium hydrate, Caustic lime, Hydrated lime, Slaked lime','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 77.
Formula: Ca(OH)2
RTECS: EW2800000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 7020 OSHA ID121
Physical description: White, odorless powder. [Note: Readily absorbs CO2 from the air to form calcium carbonate.]
Incompatibilities and reactivities: Maleic anhydride, phosphorus, nitroethane, nitromethane, nitroparaffins, nitropropane [Note: Attacks some metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; eye, skin burns; skin vesic; cough, bron, pneu TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed 47','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','86b404f94edea76927e85beea7e0f3000c37ea73d67876c4ac038fbb66ba3580',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0093-calcium-oxide','Calcium oxide','September 2007, third printing','Publication 2005-149, PDF page 78',NULL,'1305-78-8','Calcium oxide',NULL,'NIOSH 7020, 7303 OSHA ID121','Burned lime, Burnt lime, Lime, Pebble lime, Quick lime, Unslaked lime','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 78.
Formula: CaO
RTECS: EW3100000
IDLH: 25 mg/m3
Exposure limits: NIOSH REL: TWA 2 mg/m3 OSHA PEL: TWA 5 mg/m3
Measurement methods: NIOSH 7020, 7303 OSHA ID121
Physical description: White or gray, odorless lumps or granular powder.
Incompatibilities and reactivities: Water (liberates heat), fluorine, ethanol [Note: Reacts with water to form calcium hydroxide.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp tract; ulcer, perf nasal septum; pneu; derm TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e8529ebae5a59a4027c1c480bda5eae388595c714b267494bde2028678a0f622',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0094-calcium-silicate','Calcium silicate','September 2007, third printing','Publication 2005-149, PDF page 78',NULL,'1344-95-2','Calcium silicate',NULL,'NIOSH 7020 OSHA ID121','Calcium hydrosilicate, Calcium metasilicate, Calcium monosilicate, Calcium salt of silicic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 78.
Formula: CaSiO3
RTECS: VV9150000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 7020 OSHA ID121
Physical description: White or cream-colored, free-flowing powder. [Note: The commercial product is prepared from diatomaceous earth & lime.]
Incompatibilities and reactivities: None reported [Note: After prolonged contact with water, solution reverts to soluble calcium salts & amorphous silica.]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, upper resp sys TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Fresh air 48','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','47e74dff73a69d8857362f6fa5f4969d6cb9b6ec047d62f1bb68129f022951c2',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0095-calcium-sulfate','Calcium sulfate','September 2007, third printing','Publication 2005-149, PDF page 79',NULL,'7778-18-9','Calcium sulfate',NULL,'NIOSH 0500, 0600','Anhydrous calcium sulfate, Anhydrous gypsum, Anhydrous sulfate of lime, Calcium salt of sulfuric acid [Note: Gypsum is the dihydrate form & Plaster of Paris is the hemihydrate form.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 79.
Formula: CaSO4
RTECS: WS6920000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: Odorless, white powder or colorless, crystalline solid. [Note: May have blue, gray, or reddish tinge.]
Incompatibilities and reactivities: Diazomethane, aluminum, phosphorus, water [Note: Hygroscopic (i.e., absorbs moisture from the air). Reacts with water to form Gypsum & Plaster of Paris.]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, upper resp sys; conj; rhinitis, epis TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Fresh air C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8db87a50cb3e62bd8a99fbf0e5dbfc2ae392e0dc0adcaa6aabf21b6c67ac1cb7',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0096-camphor-synthetic','Camphor (synthetic)','September 2007, third printing','Publication 2005-149, PDF page 79',NULL,'76-22-2','Camphor (synthetic)',NULL,'NIOSH 1301, 2553 OSHA 7','2-Camphonone, Gum camphor, Laurel camphor, Synthetic camphor','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 79.
Formula: C10H16O
RTECS: EX1225000
IDLH: 200 mg/m3
Exposure limits: NIOSH REL: TWA 2 mg/m3 OSHA PEL: TWA 2 mg/m3
Measurement methods: NIOSH 1301, 2553 OSHA 7
Physical description: Colorless or white crystals with a penetrating, aromatic odor.
Incompatibilities and reactivities: Strong oxidizers (especially chromic anhydride & potassium permanganate)
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, muc memb; nau, vomit, diarr; head, dizz, excitement, epilep convuls TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 49','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','adcd8cca49f977b48e5658fd8c95ab442fb54e66f0d71fd6c70b8c45885df4b0',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0097-caprolactam','Caprolactam','September 2007, third printing','Publication 2005-149, PDF page 80',NULL,'105-60-2','Caprolactam',NULL,'OSHA PV2012','Aminocaproic lactam, epsilon-Caprolactam, Hexahydro-2H-azepin-2-one, 2-Oxohexamethyleneimine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 80.
Formula: C2H11NO
RTECS: CM3675000
IDLH: N.D.
Exposure limits: NIOSH REL: Dust: TWA 1 mg/m3 ST 3 mg/m3 Vapor: TWA 0.22 ppm (1 mg/m3) ST 0.66 ppm (3 mg/m3) OSHA PEL†: none
Measurement methods: OSHA PV2012
Physical description: White, crystalline solid or flakes with an unpleasant odor. [Note: Significant vapor concentrations would be expected only at elevated temperatures.]
Incompatibilities and reactivities: Strong oxidizers, (acetic acid + dinitrogen trioxide)
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit skin, eyes, resp sys; epis; derm, skin sens; asthma; irrity, conf, dizz, head; abdom cramps, diarr, nau, vomit; liver, kidney inj TO: Eyes, skin, resp sys, CNS, CVS, liver, kidneys
First aid: Eye: Irr immed Skin: Water wash immed Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','74a94f35b778544b6e7dfd937aef8d70ea24b3bc7c5b861e47072a825d377e43',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0098-captafol','Captafol','September 2007, third printing','Publication 2005-149, PDF page 80',NULL,'2425-06-1','Captafol',NULL,'NIOSH 0500','Captofol; Difolatan®; N-((1,1,2,2-Tetrachloroethyl)thio)-4-cyclohexene-1,2-dicarboximide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 80.
Formula: C10H9Cl14NO2S
RTECS: GW4900000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca OSHA PEL†: none TWA 0.1 mg/m3 [skin] See Appendix A
Measurement methods: NIOSH 0500
Physical description: White, crystalline solid with a slight, characteristic pungent odor. [fungicide] [Note: Available commercially as a wettable powder or in liquid form.]
Incompatibilities and reactivities: Acids, acid vapors, strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; derm, skin sens; conj; bron, wheez; diarr, vomit; liver, kidney inj; high BP; in animals: terato effects; [carc] TO: Eyes, skin, resp sys, CNS, liver, kidneys, CVS [in animals: tumors at many sites]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 50','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e459d60e1e37e4a6949d15b6698d82264b16ad5fa82278bb32510df7fea91cf4',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0099-captan','Captan','September 2007, third printing','Publication 2005-149, PDF page 81',NULL,'133-06-2','Captan',NULL,'NIOSH 5601, 9202, 9205','Captane; N-Trichloromethylmercapto-4-cyclohexene-1,2-dicarboximide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 81.
Formula: C9H8Cl3NO2S
RTECS: GW5075000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca OSHA PEL†: none TWA 5 mg/m3 See Appendix A
Measurement methods: NIOSH 5601, 9202, 9205
Physical description: Odorless, white, crystalline powder. [fungicide] [Note: Commercial product is a yellow powder with a pungent odor.]
Incompatibilities and reactivities: Strong alkaline materials (e.g., hydrated lime) [Note: Corrosive to metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, upper resp sys; blurred vision; derm, skin sens; dysp; diarr, vomit; [carc] TO: Eyes, skin, resp sys, GI tract, liver, kidneys [in animals: duodenal tumors]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a7bf067c9fec7d3b1f7b9499d22f505f656d3fe18bd75bc8278f72290a9a186d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0100-carbaryl','Carbaryl','September 2007, third printing','Publication 2005-149, PDF page 81',NULL,'63-25-2','Carbaryl',NULL,'NIOSH 5006, 5601 OSHA 63','α-Naphthyl N-methyl-carbamate, 1-Naphthyl N-Methyl-carbamate, Sevin®','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 81.
Formula: CH3NHCOOC10H7
RTECS: EC5950000
IDLH: 100 mg/m3
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL: TWA 5 mg/m3
Measurement methods: NIOSH 5006, 5601 OSHA 63
Physical description: White or gray, odorless solid. [pesticide]
Incompatibilities and reactivities: Strong oxidizers, strongly alkaline pesticides
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Miosis, blurred vision, tear; rhin, salv; sweat; abdom cramps, nau, vomit, diarr; tremor; cyan; convuls; irrit skin; possible repro effects TO: Resp sys, CNS, CVS, skin, blood chol, repro sys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed 51','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2800fe81bf495ad490d8a6acbdd5ade244648b79829de38da7e10043e5245f93',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0101-carbofuran','Carbofuran','September 2007, third printing','Publication 2005-149, PDF page 82',NULL,'1563-66-2','Carbofuran',NULL,'NIOSH 5601','2,3-Dihydro-2,2-dimethyl-7-benzofuranyl methylcarbamate; Furacarb®; Furadan®','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 82.
Formula: C12H15NO3
RTECS: FB9450000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 5601
Physical description: Odorless, white or grayish, crystalline solid. [insecticide] [Note: May be dissolved in a liquid carrier.]
Incompatibilities and reactivities: Alkaline substances, acid, strong oxidizers (e.g., perchlorates, peroxides, chlorates, nitrates, permanganates)
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Miosis, blurred vision; sweat, salv, abdom cramps, diarr, head, nau, vomit; lass, musc twitch, inco, convuls TO: CNS, PNS, blood chol
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Fresh air Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','59c8190df7ba92e84e8a71cc4a6796ba811f31eae0e3b84f3d0807e93f34d953',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0102-carbon-black','Carbon black','September 2007, third printing','Publication 2005-149, PDF page 82',NULL,'1333-86-4','Carbon black',NULL,'NIOSH 5000 OSHA ID196','Acetylene black, Channel black, Furnace black, Lamp black, Thermal black','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 82.
Formula: C
RTECS: FF5800000
IDLH: 1750 mg/m3
Exposure limits: NIOSH REL: TWA 3.5 mg/m3 Carbon black in presence of polycyclic aromatic hydrocarbons (PAHs): Ca TWA 0.1 mg PAHs/m3 See Appendix A See Appendix C OSHA PEL: TWA 3.5 mg/m3
Measurement methods: NIOSH 5000 OSHA ID196
Physical description: Black, odorless solid.
Incompatibilities and reactivities: Strong oxidizers such as chlorates, bromates & nitrates
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Cough; irrit eyes; in presence of polycyclic aromatic hydrocarbons: [carc] TO: Resp sys, eyes [lymphatic cancer (in presence of PAHs)]
First aid: Eye: Irr prompt Breath: Fresh air 52','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4cc83c05fa55a9c1cc5bfd0fd426c05bdec726de069fbbf67d01b4f73a0894b9',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0103-carbon-dioxide','Carbon dioxide','September 2007, third printing','Publication 2005-149, PDF page 83',NULL,'124-38-9','Carbon dioxide',NULL,'NIOSH 6603 OSHA ID172','Carbonic acid gas, Dry ice [Note: Normal constituent of air (about 300 ppm)].','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 83.
Formula: CO2
RTECS: FF6400000
IDLH: 40,000 ppm
Exposure limits: NIOSH REL: TWA 5000 ppm (9000 mg/m3) ST 30,000 ppm (54,000 mg/m3) OSHA PEL†: TWA 5000 ppm (9000 mg/m3)
Measurement methods: NIOSH 6603 OSHA ID172
Physical description: Colorless, odorless gas. [Note: Shipped as a liquefied compressed gas. Solid form is utilized as dry ice.]
Incompatibilities and reactivities: Dusts of various metals, such as magnesium, zirconium, titanium, aluminum, chromium & manganese are ignitable and explosive when suspended in carbon dioxide. Forms carbonic acid in water.
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid/solid) SY: Head, dizz, restless, pares; dysp; sweat, mal; incr heart rate, card output, BP; coma; asphy; convuls; frostbite (liq, dry ice) TO: Resp sys, CVS
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','afa87ff6266d4e95c8f582448686e7ab7a75f32ead1eb7b8f89f67bc5031afdd',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0104-carbon-disulfide','Carbon disulfide','September 2007, third printing','Publication 2005-149, PDF page 83',NULL,'75-15-0','Carbon disulfide',NULL,'NIOSH 1600, 3800','Carbon bisulfide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 83.
Formula: CS2
RTECS: FF6650000
IDLH: 500 ppm
Exposure limits: NIOSH REL: TWA 1 ppm (3 mg/m3) ST 10 ppm (30 mg/m3) [skin] OSHA PEL†: TWA 20 ppm C 30 ppm 100 ppm (30-minute maximum peak)
Measurement methods: NIOSH 1600, 3800
Physical description: Colorless to faint-yellow liquid with a sweet ether-like odor. [Note: Reagent grades are foul smelling.]
Incompatibilities and reactivities: Strong oxidizers; chemically-active metals such as sodium, potassium & zinc; azides; rust; halogens; amines [Note: Vapors may be ignited by contact with an ordinary light bulb.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Dizz, head, poor sleep, lass, anxi, anor, low-wgt; psychosis; polyneur; Parkinson-like syndrome; ocular changes; coronary heart disease; gastritis; kidney, liver inj; eye, skin burns; derm; repro effects TO: CNS, PNS, CVS, eyes, kidneys, liver, skin, repro sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 53','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','215a59cf5fb409880395c358d0f01ceff5068709a9d21dc6fc34ad8b81c48052',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0105-carbon-monoxide','Carbon monoxide','September 2007, third printing','Publication 2005-149, PDF page 84',NULL,'630-08-0','Carbon monoxide',NULL,'NIOSH 6604 OSHA ID209, ID210','Carbon oxide, Flue gas, Monoxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 84.
Formula: CO
RTECS: FG3500000
IDLH: 1200 ppm
Exposure limits: NIOSH REL: TWA 35 ppm (40 mg/m3) C 200 ppm (229 mg/m3) OSHA PEL†: TWA 50 ppm (55 mg/m3)
Measurement methods: NIOSH 6604 OSHA ID209, ID210
Physical description: Colorless, odorless gas. [Note: Shipped as a nonliquefied or liquefied compressed gas.]
Incompatibilities and reactivities: Strong oxidizers, bromine trifluoride, chlorine trifluoride, lithium
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Head, tachypnea, nau, lass, dizz, conf, halu; cyan; depres S-T segment of electrocardiogram, angina, syncope TO: CVS, lungs, blood, CNS
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','64dc5139b9363d8ae1da9c7e0b2f70f1a332c8ea9bbdce2df62ef3fd8f08cce3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0106-carbon-tetrabromide','Carbon tetrabromide','September 2007, third printing','Publication 2005-149, PDF page 84',NULL,'558-13-4','Carbon tetrabromide',NULL,'None available','Carbon bromide, Methane tetrabromide, Tetrabromomethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 84.
Formula: CBr4
RTECS: FG4725000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.1 ppm (1.4 mg/m3) ST 0.3 ppm (4 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless to yellow-brown crystals with a slight odor.
Incompatibilities and reactivities: Strong oxidizers, hexacyclohexyldilead, lithium
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; lac; lung, liver, kidney inj; in animals: corn damage TO: Eyes, skin, resp sys, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed 54','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c592176a260522f9a410cd4d528eb3a290b229cb1c08deb6fdddb6fcba6897c9',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0107-carbon-tetrachloride','Carbon tetrachloride','September 2007, third printing','Publication 2005-149, PDF page 85',NULL,'56-23-5','Carbon tetrachloride',NULL,'NIOSH 1003 OSHA 7','Carbon chloride, Carbon tet, Freon® 10, Halon® 104, Tetrachloromethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 85.
Formula: CCl4
RTECS: FG4900000
IDLH: Ca [200 ppm]
Exposure limits: NIOSH REL: Ca ST 2 ppm (12.6 mg/m3) [60-minute] See Appendix A OSHA PEL†: TWA 10 ppm C 25 ppm 200 ppm (5-minute maximum peak in any 4 hours)
Measurement methods: NIOSH 1003 OSHA 7
Physical description: Colorless liquid with a characteristic ether-like odor.
Incompatibilities and reactivities: Chemically-active metals such as sodium, potassium & magnesium; fluorine; aluminum [Note: Forms highly toxic phosgene gas when exposed to flames or welding arcs.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; CNS depres; nau, vomit; liver, kidney inj; drow, dizz, inco; [carc] TO: CNS, eyes, lungs, liver, kidneys, skin [in animals: liver cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','068f4be9fef8343d12d95931d54538e62c2a44fb3fbaa3730ab312337c7fb278',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0108-carbonyl-fluoride','Carbonyl fluoride','September 2007, third printing','Publication 2005-149, PDF page 85',NULL,'353-50-4','Carbonyl fluoride',NULL,'None available','Carbon difluoride oxide, Carbon fluoride oxide, Carbon oxyfluoride, Carbonyl difluoride, Fluoroformyl fluoride, Fluorophosgene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 85.
Formula: COF2
RTECS: FG6125000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 2 ppm (5 mg/m3) ST 5 ppm (15 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless gas with a pungent and very irritating odor. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Heat, moisture, hexafluoroisopropylideneamino-lithium [Note: Reacts with water to form hydrogen fluoride & carbon dioxide.]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, muc memb, resp sys; eye, skin burns; lac; cough, pulm edema, dysp; chronic exposure: GI pain, musc fib, skeletal fluorosis; liquid: frostbite TO: Eyes, skin, resp sys, bone
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support 55','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','187e9e8bcb80f73efe5863b9cc24f87e402a3a9f537721a0a97dc5815e833f0d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0109-catechol','Catechol','September 2007, third printing','Publication 2005-149, PDF page 86',NULL,'120-80-9','Catechol',NULL,'OSHA PV2014','1,2-Benzenediol; o-Benzenediol; 1,2-Dihydroxybenzene; o-Dihydroxybenzene; 2-Hydroxyphenol; Pyrocatechol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 86.
Formula: C6H4(OH)2
RTECS: UX1050000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 ppm (20 mg/m3) [skin] OSHA PEL†: none
Measurement methods: OSHA PV2014
Physical description: Colorless, crystalline solid with a faint odor. [Note: Discolors to brown in air & light.]
Incompatibilities and reactivities: Strong oxidizers, nitric acid
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; skin sens, derm; lac, burns eyes; convuls, incr BP, kidney inj TO: Eyes, skin, resp sys, CNS, kidneys
First aid: Eye: Irr immed Skin: Water wash immed Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','24c609161e4d09eb50fb34c24cadefb341966e57e414fee894c2385f2d8bb343',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0110-cellulose','Cellulose','September 2007, third printing','Publication 2005-149, PDF page 86',NULL,'9004-34-6','Cellulose',NULL,'NIOSH 0500, 0600, 7404','Hydroxycellulose, Pyrocellulose','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 86.
Formula: (C6H10O5)n
RTECS: FJ5691460
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600, 7404
Physical description: Odorless, white substance. [Note: The principal fiber cell wall material of vegetable tissues (wood, cotton, flax, grass, etc.).]
Incompatibilities and reactivities: Water, bromine pentafluoride, sodium nitrate, fluorine, strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, muc memb TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Fresh air 56','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2137a5c63e9ab2f979383b693f42a174a2f82853ca9f9fdcd6d24b3a54a02466',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0111-cesium-hydroxide','Cesium hydroxide','September 2007, third printing','Publication 2005-149, PDF page 87',NULL,'21351-79-1','Cesium hydroxide',NULL,'None available','Cesium hydrate, Cesium hydroxide dimer','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 87.
Formula: CsOH
RTECS: FK9800000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 2 mg/m3 OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless or yellowish, crystalline solid. [Note: Hygroscopic (i.e., absorbs moisture from the air).]
Incompatibilities and reactivities: Water, acids, CO2, metals (e.g., Al, Pb, Sn, Zn), oxygen [Note: CsOH is a strong base, causing the generation of considerable heat in contact with water or moisture.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; eye, skin burns TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bb4ef9d1fb81f51d46c7249871c2f5c53e3259ed23c2050239efd196ce0b6ede',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0112-chlordane','Chlordane','September 2007, third printing','Publication 2005-149, PDF page 87',NULL,'57-74-9','Chlordane',NULL,'NIOSH 5510 OSHA 67','Chlordan; Chlordano; 1,2,4,5,6,7,8,8-Octachloro-3a,4,7,7a-tetrahydro-4,7-methanoindane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 87.
Formula: C10H6Cl8
RTECS: PB9800000
IDLH: Ca [100 mg/m3]
Exposure limits: NIOSH REL: Ca TWA 0.5 mg/m3 [skin] See Appendix A OSHA PEL: TWA 0.5 mg/m3 [skin]
Measurement methods: NIOSH 5510 OSHA 67
Physical description: Amber-colored, viscous liquid with a pungent, chlorine-like odor. [insecticide]
Incompatibilities and reactivities: Strong oxidizers, alkaline reagents
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Blurred vision; conf; ataxia, delirium; cough; abdom pain, nau, vomit, diarr; irrity, tremor, convuls; anuria; in animals: lung, liver, kidney damage; [carc] TO: CNS, eyes, lungs, liver, kidneys [in animals: liver cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 57','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6b36061957c14a68fdb5ce370244142c7647bc6a9488b0a049203c4d891f7edb',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0113-chlorinated-camphene','Chlorinated camphene','September 2007, third printing','Publication 2005-149, PDF page 88',NULL,'8001-35-2','Chlorinated camphene',NULL,'NIOSH 5039','Chlorocamphene, Octachlorocamphene, Polychlorocamphene, Toxaphene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 88.
Formula: C10H10Cl8
RTECS: XW5250000
IDLH: Ca [200 mg/m3]
Exposure limits: NIOSH REL: Ca [skin] See Appendix A OSHA PEL†: TWA 0.5 mg/m3 [skin]
Measurement methods: NIOSH 5039
Physical description: Amber, waxy solid with a mild, piney, chlorine- and camphor- like odor. [insecticide]
Incompatibilities and reactivities: Strong oxidizers [Note: Slightly corrosive to metals under moist conditions.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Nau, conf, agitation, tremor, convuls, uncon; dry, red skin; [carc] TO: CNS, skin [in animals: liver cancer]
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f32a9ab679f0f7d4ca4a4577a2881713b2660a7d98d5e6ac38e150cf5cda3aeb',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0114-chlorinated-diphenyl-oxide','Chlorinated diphenyl oxide','September 2007, third printing','Publication 2005-149, PDF page 88',NULL,NULL,'Chlorinated diphenyl oxide',NULL,'NIOSH 5025','Synonyms depend on the degree of chlorination of diphenyl oxide [(C6H5)2O], ranging from monochlorodiphenyl oxide [(C6H4Cl)O(C6H5)] to decachlorodiphenyl oxide [(C6Cl5)O(C6Cl5)].','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 88.
Formula: C12H10-nClnO
IDLH: 5 mg/m3
Exposure limits: NIOSH REL: TWA 0.5 mg/m3 OSHA PEL: TWA 0.5 mg/m3
Measurement methods: NIOSH 5025
Physical description: Appearance and odor vary depending upon the specific compound.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Acne-form derm, liver damage TO: Skin, liver
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed 58','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bfa532dd0f151185823065863fac2592ce80bf146cf93f9cf8cb27b04560f0a2',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0115-chlorine','Chlorine','September 2007, third printing','Publication 2005-149, PDF page 89',NULL,'7782-50-5','Chlorine',NULL,'NIOSH 6011 OSHA ID101, ID126SGX','Molecular chlorine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 89.
Formula: Cl2
RTECS: FO2100000
IDLH: 10 ppm
Exposure limits: NIOSH REL: C 0.5 ppm (1.45 mg/m3) [15-minute] OSHA PEL†: C 1 ppm (3 mg/m3)
Measurement methods: NIOSH 6011 OSHA ID101, ID126SGX
Physical description: Greenish-yellow gas with a pungent, irritating odor. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Reacts explosively or forms explosive compounds with many common substances such as acetylene, ether, turpentine, ammonia, fuel gas, hydrogen & finely divided metals.
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Burning of eyes, nose, mouth; lac, rhin; cough, choking, subs pain; nau, vomit; head, dizz; syncope; pulm edema; pneu; hypox; derm; liquid: frostbite TO: Eyes, skin, resp sys
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','986b3ebec0df6b0e7ebc7d9c6542a87106e149668a4eaf164e5caea335055bca',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0116-chlorine-dioxide','Chlorine dioxide','September 2007, third printing','Publication 2005-149, PDF page 89',NULL,'10049-04-4','Chlorine dioxide',NULL,'OSHA ID126SGX, ID202','Chlorine oxide, Chlorine peroxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 89.
Formula: ClO2
RTECS: FO3000000
IDLH: 5 ppm
Exposure limits: NIOSH REL: TWA 0.1 ppm (0.3 mg/m3) ST 0.3 ppm (0.9 mg/m3) OSHA PEL†: TWA 0.1 ppm (0.3 mg/m3)
Measurement methods: OSHA ID126SGX, ID202
Physical description: Yellow to red gas or a red-brown liquid (below 52°F) with an unpleasant odor similar to chlorine and nitric acid.
Incompatibilities and reactivities: Organic materials, heat, phosphorus, potassium hydroxide, sulfur, mercury, carbon monoxide [Note: Unstable in light. A powerful oxidizer.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing (liquid), Con SY: Irrit eyes, nose, throat; cough, wheez, bron, pulm edema; chronic bron TO: Eyes, resp sys
First aid: Eye: Irr immed (liquid) Skin: Soap wash immed (liquid) Breath: Resp support Swallow: Medical attention immed (liquid) 59','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b896f55398943fda6c485da171235b52db289a11728ec319a228c1a52d68bb39',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0117-chlorine-trifluoride','Chlorine trifluoride','September 2007, third printing','Publication 2005-149, PDF page 90',NULL,'7790-91-2','Chlorine trifluoride',NULL,'None available','Chlorine fluoride, Chlorotrifluoride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 90.
Formula: ClF3
RTECS: FO2800000
IDLH: 20 ppm
Exposure limits: NIOSH REL: C 0.1 ppm (0.4 mg/m3) OSHA PEL: C 0.1 ppm (0.4 mg/m3)
Measurement methods: None available
Physical description: Colorless gas or a greenish-yellow liquid (below 53°F) with a somewhat sweet, suffocating odor. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Oxidizers, water, acids, combustible materials, sand, glass, metals (corrosive) [Note: Reacts with water to form chlorine & hydrofluoric acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing (liquid), Con SY: Eye, skin burns (liq or high vap conc); resp irrit; in animals: lac, corn ulcer; pulm edema TO: Skin, eyes, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed (liquid) C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0c64fec7109e9711507671bec515001f4f2aaffc9d58f3296a30197116a8d928',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0118-chloroacetaldehyde','Chloroacetaldehyde','September 2007, third printing','Publication 2005-149, PDF page 90',NULL,'107-20-0','Chloroacetaldehyde',NULL,'NIOSH 2015 OSHA 76','Chloroacetaldehyde (40% aqueous solution), 2-Chloroacetaldehyde, 2-Chloroethanal','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 90.
Formula: ClCH2CHO
RTECS: AB2450000
IDLH: 45 ppm
Exposure limits: NIOSH REL: C 1 ppm (3 mg/m3) OSHA PEL: C 1 ppm (3 mg/m3)
Measurement methods: NIOSH 2015 OSHA 76
Physical description: Colorless liquid with an acrid, penetrating odor. [Note: Typically found as a 40% aqueous solution.]
Incompatibilities and reactivities: Oxidizers, acids
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit skin, eyes, muc memb; skin burns; eye damage; pulm edema; skin, resp sys sens TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 60','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ed58e6171dfb056c2f6d2870c6ae3f3b8be5373ae4bda08d1cf17ed3489c275e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0119-chloroacetophenone','α-Chloroacetophenone','September 2007, third printing','Publication 2005-149, PDF page 91',NULL,'532-27-4','α-Chloroacetophenone',NULL,'NIOSH P&CAM291 (II-5)','2-Chloroacetophenone, Chloromethyl phenyl ketone, Mace®, Phenacyl chloride, Phenyl chloromethyl ketone, Tear gas','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 91.
Formula: C6H5COCH2Cl
RTECS: AM6300000
IDLH: 15 mg/m3
Exposure limits: NIOSH REL: TWA 0.3 mg/m3 (0.05 ppm) OSHA PEL: TWA 0.3 mg/m3 (0.05 ppm)
Measurement methods: NIOSH P&CAM291 (II-5)
Physical description: Colorless to gray crystalline solid with a sharp, irritating odor.
Incompatibilities and reactivities: Water, steam, strong oxidizers [Note: Slowly corrodes metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; pulm edema TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f90ebcc821b29f5ef5cb7befc73ab7da1afb7f459c70714bb68618247a06f935',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0120-chloroacetyl-chloride','Chloroacetyl chloride','September 2007, third printing','Publication 2005-149, PDF page 91',NULL,'79-04-9','Chloroacetyl chloride',NULL,'None available','Chloroacetic acid chloride, Chloroacetic chloride, Monochloroacetyl chloride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 91.
Formula: ClCH2COCl
RTECS: AO6475000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.05 ppm (0.2 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless to yellowish liquid with a strong, pungent odor.
Incompatibilities and reactivities: Water, alcohols, bases, metals (corrosive), amines [Note: Decomposes in water to form chloroacetic acid & hydrogen chloride gas.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; eye, skin burns; cough, wheez, dysp; lac TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 61','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','38a0f8e932b1576825d023c56317dc0fdc2b0b9ea5941b71027a9419743d5ff3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0121-chlorobenzene','Chlorobenzene','September 2007, third printing','Publication 2005-149, PDF page 92',NULL,'108-90-7','Chlorobenzene',NULL,'NIOSH 1003 OSHA 7','Benzene chloride, Chlorobenzol, MCB, Monochlorobenzene, Phenyl chloride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 92.
Formula: C6H5Cl
RTECS: CZ0175000
IDLH: 1000 ppm
Exposure limits: NIOSH REL: See Appendix D OSHA PEL: TWA 75 ppm (350 mg/m3)
Measurement methods: NIOSH 1003 OSHA 7
Physical description: Colorless liquid with an almond-like odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose; drow, inco; CNS depres; in animals: liver, lung, kidney inj TO: Eyes, skin, resp sys, CNS, liver
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bc9e3503e752d034ba46c81d72636f51f31c0dc6fee1cc9971973243ba8b43c3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0122-o-chlorobenzylidene-malononitrile','o-Chlorobenzylidene malononitrile','September 2007, third printing','Publication 2005-149, PDF page 92',NULL,'2698-41-1','o-Chlorobenzylidene malononitrile',NULL,'NIOSH P&CAM304 (II-5)','2-Chlorobenzalmalonitrile, CS, OCBM','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 92.
Formula: ClC6H4CH=C(CN)2
RTECS: OO3675000
IDLH: 2 mg/m3
Exposure limits: NIOSH REL: C 0.05 ppm (0.4 mg/m3) [skin] OSHA PEL†: TWA 0.05 ppm (0.4 mg/m3)
Measurement methods: NIOSH P&CAM304 (II-5)
Physical description: White crystalline solid with a pepper-like odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Pain, burn eyes, lac, conj; eryt eyelids, blepharospasm; irrit throat, cough, chest tight; head; eryt, vesic skin TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 62','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','25ed9852ff9c69264e7e28826ab1859e3a45644d70cade7afdc6956a66ce2e6d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0123-chlorobromomethane','Chlorobromomethane','September 2007, third printing','Publication 2005-149, PDF page 93',NULL,'74-97-5','Chlorobromomethane',NULL,'NIOSH 1003','Bromochloromethane, CB, CBM, Fluorocarbon 1011, Halon® 1011, Methyl chlorobromide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 93.
Formula: CH2BrCl
RTECS: PA5250000
IDLH: 2000 ppm
Exposure limits: NIOSH REL: TWA 200 ppm (1050 mg/m3) OSHA PEL: TWA 200 ppm (1050 mg/m3)
Measurement methods: NIOSH 1003
Physical description: Colorless to pale-yellow liquid with a chloroform-like odor. [Note: May be used as a fire extinguishing agent.]
Incompatibilities and reactivities: Chemically-active metals such as calcium, powdered aluminum, zinc, and magnesium
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, throat; conf, dizz, CNS depres; pulm edema TO: Eyes, skin, resp sys, liver, kidneys, CNS
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','06d88b27bdf906b8722887bb31997194d976ab5502c3875c9fb92cee8a30dce6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0124-chlorodifluoromethane','Chlorodifluoromethane','September 2007, third printing','Publication 2005-149, PDF page 93',NULL,'75-45-6','Chlorodifluoromethane',NULL,'NIOSH 1018','Difluorochloromethane, Fluorocarbon-22, Freon® 22, Genetron® 22, Monochlorodifluoromethane, Refrigerant 22','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 93.
Formula: CHClF2
RTECS: PA6390000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1000 ppm (3500 mg/m3) ST 1250 ppm (4375 mg/m3) OSHA PEL†: none
Measurement methods: NIOSH 1018
Physical description: Colorless gas with a faint, sweetish odor. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Alkalis, alkaline earth metals (e.g., powdered aluminum, sodium, potassium, zinc)
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Irrit resp sys; conf, drow, ringing in ears; heart palp, card arrhy; asphy; liver, kidney, spleen inj; liquid: frostbite TO: Resp sys, CVS, CNS, liver, kidneys, spleen
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support 63','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bfd8b56d2c940415f6ebd92cffa3f5ebaa56d6da21608d7c4c55bb9c96a6f70e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0125-chlorodiphenyl-42-chlorine','Chlorodiphenyl (42% chlorine)','September 2007, third printing','Publication 2005-149, PDF page 94',NULL,'53469-21-9','Chlorodiphenyl (42% chlorine)',NULL,'NIOSH 5503 OSHA PV2089','Aroclor® 1242, PCB, Polychlorinated biphenyl C','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 94.
Formula: C6H4ClC6H3Cl2 (approx)
RTECS: TQ1356000
IDLH: Ca [5 mg/m3]
Exposure limits: NIOSH REL*: Ca OSHA PEL: TWA 1 mg/m3 [skin] TWA 0.001 mg/m3 See Appendix A [*Note: The REL also applies to other PCBs.]
Measurement methods: NIOSH 5503 OSHA PV2089
Physical description: Colorless to light-colored, viscous liquid with a mild, hydrocarbon odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes; chloracne; liver damage; repro effects; [carc] TO: Skin, eyes, liver, repro sys [in animals: tumors of the pituitary gland & liver, leukemia]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','1a1af531470d16cccaf3d48c832d7606294782d8aa28a2fa76b3bd4786b19a8f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0126-chlorodiphenyl-54-chlorine','Chlorodiphenyl (54% chlorine)','September 2007, third printing','Publication 2005-149, PDF page 94',NULL,'11097-69-1','Chlorodiphenyl (54% chlorine)',NULL,'NIOSH 5503 OSHA PV2088','Aroclor® 1254, PCB, Polychlorinated biphenyl','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 94.
Formula: C6H3Cl2C6H2Cl3 (approx)
RTECS: TQ1360000
IDLH: Ca [5 mg/m3]
Exposure limits: NIOSH REL*: Ca OSHA PEL: TWA 0.5 mg/m3 [skin] TWA 0.001 mg/m3 See Appendix A [*Note: The REL also applies to other PCBs.]
Measurement methods: NIOSH 5503 OSHA PV2088
Physical description: Colorless to pale-yellow, viscous liquid or solid (below 50°F) with a mild, hydrocarbon odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, chloracne; liver damage; repro effects; [carc] TO: Skin, eyes, liver, repro sys [in animals: tumors of the pituitary gland & liver, leukemia]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8766370de91ecab71eefb56dc5b62332f6b1f74beb012a1b183cba942c84ed7c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0127-chloroform','Chloroform','September 2007, third printing','Publication 2005-149, PDF page 95',NULL,'67-66-3','Chloroform',NULL,'NIOSH 1003','Methane trichloride, Trichloromethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 95.
Formula: CHCl3
RTECS: FS9100000
IDLH: Ca [500 ppm]
Exposure limits: NIOSH REL: Ca ST 2 ppm (9.78 mg/m3) [60-minute] See Appendix A OSHA PEL†: C 50 ppm (240 mg/m3)
Measurement methods: NIOSH 1003
Physical description: Colorless liquid with a pleasant odor.
Incompatibilities and reactivities: Strong caustics; chemically-active metals such as aluminum or magnesium powder, sodium & potassium; strong oxidizers [Note: When heated to decomposition, forms phosgene gas.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; dizz, mental dullness, nau, conf; head, lass; anes; enlarged liver; [carc] TO: Liver, kidneys, heart, eyes, skin, CNS [in animals: liver & kidney cancer]
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f3fd864587f62aa3a0633c1fc14104c0974a68ce9f13166dfef0cf84355c4774',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0128-bis-chloromethyl-ether','bis-Chloromethyl ether','September 2007, third printing','Publication 2005-149, PDF page 95',NULL,'542-88-1','bis-Chloromethyl ether',NULL,'OSHA 10','BCME, bis-CME, Chloromethyl ether, Dichlorodimethyl ether, Dichloromethyl ether, Oxybis(chloromethane)','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 95.
Formula: (CH2Cl)2O
RTECS: KN1575000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca OSHA PEL: [1910.1008] See Appendix A See Appendix B
Measurement methods: OSHA 10
Physical description: Colorless liquid with a suffocating odor.
Incompatibilities and reactivities: Acids, water [Note: Reacts with water to form hydrochloric acid & formaldehyde.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, muc memb, resp sys; pulm congestion, edema; corn damage, nec; decr pulm function, cough, dysp, wheez; blood-stained sputum, bronchial secretions; [carc] TO: Eyes, skin, resp sys [lung cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 65','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','fe451df20479a248736d79c2280850cd84bdd3b5b5b8cdef3387b31a1e1ff308',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0129-chloromethyl-methyl-ether','Chloromethyl methyl ether','September 2007, third printing','Publication 2005-149, PDF page 96',NULL,'107-30-2','Chloromethyl methyl ether',NULL,'NIOSH P&CAM220 (II-1) OSHA 10','Chlorodimethyl ether, Chloromethoxymethane, CMME, Dimethylchloroether, Methylchloromethyl ether','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 96.
Formula: CH3OCH2Cl
RTECS: KN6650000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: [1910.1006] See Appendix B
Measurement methods: NIOSH P&CAM220 (II-1) OSHA 10
Physical description: Colorless liquid with an irritating odor.
Incompatibilities and reactivities: Water [Note: Reacts with water to form hydrochloric acid & formaldehyde.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, muc memb; pulm edema, pulm congestion, pneu; skin burns, nec; cough, wheez, pulm congestion; blood stained- sputum; low-wgt; bronchial secretions; [carc] TO: Eyes, skin, resp sys [in animals: skin & lung cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9e265f13d54d01d723ee4d63716196cd55aa7865212e7d002d6f86feeb4b6708',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0130-1-chloro-1-nitropropane','1-Chloro-1-nitropropane','September 2007, third printing','Publication 2005-149, PDF page 96',NULL,'600-25-9','1-Chloro-1-nitropropane',NULL,'NIOSH S211 (II-5)','Korax®, Lanstan®','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 96.
Formula: CH3CH2CHClNO2
RTECS: TX5075000
IDLH: 100 ppm
Exposure limits: NIOSH REL: TWA 2 ppm (10 mg/m3) OSHA PEL†: TWA 20 ppm (100 mg/m3)
Measurement methods: NIOSH S211 (II-5)
Physical description: Colorless liquid with an unpleasant odor. [fungicide]
Incompatibilities and reactivities: Strong oxidizers, acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: irrit eyes; pulm edema; liver, kidney, heart damage TO: Resp sys, liver, kidneys, CVS, eyes
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed 66','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','fa6c5cbab701d85e76ad8964114819d2e096b4883ec93147f77290ca9beb75ec',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0131-chloropentafluoroethane','Chloropentafluoroethane','September 2007, third printing','Publication 2005-149, PDF page 97',NULL,'76-15-3','Chloropentafluoroethane',NULL,'None available','Fluorocarbon-115, Freon® 115, Genetron® 115, Halocarbon 115, Monochloropentafluoroethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 97.
Formula: CClF2CF3
RTECS: KH7877500
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1000 ppm (6320 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless gas with a slight, ethereal odor. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Alkalis, alkaline earth metals (e.g., aluminum powder, sodium, potassium, zinc)
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Dysp; dizz, inco, narco; nau, vomit; heart palp, card arrhy, asphy; liquid: frostbite, derm TO: Skin, CNS, CVS
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','1ff7edbfb02a6d030d3c2c0da88f8cbff87739060de11ab40d3550416edae90c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0132-chloropicrin','Chloropicrin','September 2007, third printing','Publication 2005-149, PDF page 97',NULL,'76-06-2','Chloropicrin',NULL,'None available','Nitrochloroform, Nitrotrichloromethane, Trichloronitromethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 97.
Formula: CCl3NO2
RTECS: PB6300000
IDLH: 2 ppm
Exposure limits: NIOSH REL: TWA 0.1 ppm (0.7 mg/m3) OSHA PEL: TWA 0.1 ppm (0.7 mg/m3)
Measurement methods: None available
Physical description: Colorless to faint-yellow, oily liquid with an intensely irritating odor. [pesticide]
Incompatibilities and reactivities: Strong oxidizers [Note: The material may explode when heated under confinement.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; lac; cough, pulm edema; nau, vomit TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 67','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4d65a84791e7836af7ce495c44fcba51a7c8146a17e86ebfb8fd05df7724c6d8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0133-chloroprene','β-Chloroprene','September 2007, third printing','Publication 2005-149, PDF page 98',NULL,'126-99-8','β-Chloroprene',NULL,'NIOSH 1002 OSHA 112','2-Chloro-1,3-butadiene; Chlorobutadiene; Chloroprene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 98.
Formula: CH2=CClCH=CH2
RTECS: EI9625000
IDLH: Ca [300 ppm]
Exposure limits: NIOSH REL: Ca C 1 ppm (3.6 mg/m3) [15-minute] See Appendix A OSHA PEL†: TWA 25 ppm (90 mg/m3) [skin]
Measurement methods: NIOSH 1002 OSHA 112
Physical description: Colorless liquid with a pungent, ether-like odor.
Incompatibilities and reactivities: Peroxides & other oxidizers [Note: Polymerizes at room temperature unless inhibited with antioxidants.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; anxi, irrity; derm; alopecia; repro effects; [carc] TO: Eyes, skin, resp sys, repro sys [lung & skin cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6aceadb5dcdc3576a1b589d37ab9de4586147592990e6ed1942f53e1225430b8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0134-o-chlorostyrene','o-Chlorostyrene','September 2007, third printing','Publication 2005-149, PDF page 98',NULL,'2039-87-4','o-Chlorostyrene',NULL,'None available','2-Chlorostyrene, ortho-Chlorostyrene, 1-Chloro-2-ethenylbenzene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 98.
Formula: ClC6H4CH=CH2
RTECS: WL4160000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 50 ppm (285 mg/m3) ST 75 ppm (428 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless liquid.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: irrit eyes, skin; hema, prot, acidosis; enlarged liver, jaun TO: Eyes, skin, liver, kidneys, CNS, PNS
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed 68','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','52f3412a248e3826bbadd5d41ed4ab75befb50ad2fb899bde148a2b62d5a46af',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0135-o-chlorotoluene','o-Chlorotoluene','September 2007, third printing','Publication 2005-149, PDF page 99',NULL,'95-49-8','o-Chlorotoluene',NULL,'None available','1-Chloro-2-methylbenzene, 2-Chloro-1-methylbenzene, 2-Chlorotoluene, o-Tolyl chloride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 99.
Formula: ClC6H4CH3
RTECS: XS9000000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 50 ppm (250 mg/m3) ST 75 ppm (375 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless liquid with an aromatic odor.
Incompatibilities and reactivities: Acids, alkalis, oxidizers, reducing materials, water
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, muc memb; derm; drow, inco, anes; cough; liver, kidney inj TO: Eyes, skin, resp sys, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ffb1a284dced5c5746a20193c924a533178b800689709373825e3f219bdf5e77',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0136-2-chloro-6-trichloromethyl-pyridine','2-Chloro-6-trichloromethyl pyridine','September 2007, third printing','Publication 2005-149, PDF page 99',NULL,'1929-82-4','2-Chloro-6-trichloromethyl pyridine',NULL,'None available','2-Chloro-6-(trichloro-methyl)pyridine; Nitrapyrin; N-serve®; 2,2,2,6-Tetrachloro-2-picoline','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 99.
Formula: ClC5H3NCCl3
RTECS: US7525000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) ST 20 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: None available
Physical description: Colorless or white, crystalline solid with a mild, sweet odor.
Incompatibilities and reactivities: Aluminum, magnesium [Note: Emits oxides of nitrogen and chloride ion when heated to decomposition.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: No adverse effects noted in ingestion studies with animals. TO: Eyes, skin
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 69','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b99bdd6aa71e7894dc2134af3d46e0c68dfaf6e8322a41a0cff8f43d46eadf5e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0137-chlorpyrifos','Chlorpyrifos','September 2007, third printing','Publication 2005-149, PDF page 100',NULL,'2921-88-2','Chlorpyrifos',NULL,'NIOSH 5600 OSHA 62','Chlorpyrifos-ethyl; O,O-Diethyl O-3,5,6-trichloro-2-pyridyl phosphorothioate; Dursban®','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 100.
Formula: C9H11Cl3NO3PS
RTECS: TF6300000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.2 mg/m3 OSHA PEL†: none ST 0.6 mg/m3 [skin]
Measurement methods: NIOSH 5600 OSHA 62
Physical description: Colorless to white, crystalline solid with a mild, mercaptan-like odor. [pesticide] [Note: Commercial formulations may be combined with combustible liquids.]
Incompatibilities and reactivities: Strong acids, caustics, amines [Note: Corrosive to copper & brass.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Wheez, lar spasms, salv; bluish lips, skin; miosis, blurred vision; nau, vomit, abdom cramps, diarr TO: Resp sys, CNS, PNS, plasma chol
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e279b620837fee35b3907bf8b1fdeb34342d3a4da679b45812718b969df8a3b6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0138-chromic-acid-and-chromates','Chromic acid and chromates','September 2007, third printing','Publication 2005-149, PDF page 100',NULL,'1333-82-0','Chromic acid and chromates',NULL,'NIOSH 7600, 7604, 7605 OSHA ID103, ID215, W4001','Chromic acid (CrO3): Chromic anhydride, Chromic oxide, Chromium(VI) oxide (1:3), Chromium trioxide. Synonyms of chromates (i.e., chromium(VI) compounds) such as zinc chromate vary depending upon the specific compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 100.
Formula: CrO3 (acid)
RTECS: GB6650000
IDLH: Ca [15 mg/m3 {as Cr(VI)}]
Exposure limits: NIOSH REL (as Cr): Ca TWA 0.001 mg/m3 See Appendix A See Appendix C OSHA PEL (as CrO3): TWA 0.005 mg/m3 See Appendix C
Measurement methods: NIOSH 7600, 7604, 7605 OSHA ID103, ID215, W4001
Physical description: CrO3: Dark-red, odorless flakes or powder. [Note: Often used in an aqueous solution (H2CrO4).]
Incompatibilities and reactivities: Combustible, organic, or other readily oxidizable materials (paper, wood, sulfur, aluminum, plastics, etc.); corrosive to metals
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit resp sys; nasal septum perf; liver, kidney damage; leucyt, leupen, eosin; eye inj, conj; skin ulcer, sens derm; [carc] TO: Blood, resp sys, liver, kidneys, eyes, skin [lung cancer]
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed 70','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','1453b44c8b31c5217c3e7ba41db5c83617a496c0f21f5bc245249039a24a85b2',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0139-chromium-ii-compounds-as-cr','Chromium(II) compounds (as Cr)','September 2007, third printing','Publication 2005-149, PDF page 101',NULL,NULL,'Chromium(II) compounds (as Cr)',NULL,'NIOSH 7024, 7300, 7301, 7303, 9102 OSHA ID121, ID125G','Synonyms vary depending upon the specific Chromium(II) compound. [Note: Chromium(II) compounds include soluble chromous salts.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 101.
IDLH: 250 mg/m3 [as Cr(II)]
Exposure limits: NIOSH REL: TWA 0.5 mg/m3 See Appendix C OSHA PEL: TWA 0.5 mg/m3 See Appendix C
Measurement methods: NIOSH 7024, 7300, 7301, 7303, 9102 OSHA ID121, ID125G
Physical description: Appearance and odor vary depending upon the specific compound.
Incompatibilities and reactivities: Varies
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes; sens derm TO: Eyes, skin
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a0b0e6125cdb0201b568961bd3f1afd5a0cfcbb4388b74c4c421f039c6966295',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0140-chromium-iii-compounds-as-cr','Chromium(III) compounds (as Cr)','September 2007, third printing','Publication 2005-149, PDF page 101',NULL,NULL,'Chromium(III) compounds (as Cr)',NULL,'NIOSH 7024, 7300, 7301, 7303, 9102 OSHA ID121, ID125G','Synonyms vary depending upon the specific Chromium(III) compound. [Note: Chromium(III) compounds include soluble chromic salts.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 101.
IDLH: 25 mg/m3 [as Cr(III)]
Exposure limits: NIOSH REL: TWA 0.5 mg/m3 See Appendix C OSHA PEL: TWA 0.5 mg/m3 See Appendix C
Measurement methods: NIOSH 7024, 7300, 7301, 7303, 9102 OSHA ID121, ID125G
Physical description: Appearance and odor vary depending upon the specific compound.
Incompatibilities and reactivities: Varies
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes; sens derm TO: Eyes, skin
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed 71','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9ce0e90ea1202d9941be97d07489d10d6ea930e46df1d90d5853694e2fab48fd',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0141-chromium-metal','Chromium metal','September 2007, third printing','Publication 2005-149, PDF page 102',NULL,'7440-47-3','Chromium metal',NULL,'NIOSH 7024, 7300, 7301, 7303, 9102 OSHA ID121, ID125G','Chrome, Chromium','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 102.
Formula: Cr
RTECS: GB4200000
IDLH: 250 mg/m3 (as Cr)
Exposure limits: NIOSH REL: TWA 0.5 mg/m3 See Appendix C OSHA PEL*: TWA 1 mg/m3 See Appendix C [*Note: The PEL also applies to insoluble chromium salts.]
Measurement methods: NIOSH 7024, 7300, 7301, 7303, 9102 OSHA ID121, ID125G
Physical description: Blue-white to steel-gray, lustrous, brittle, hard, odorless solid.
Incompatibilities and reactivities: Strong oxidizers (such as hydrogen peroxide), alkalis
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin; lung fib (histologic) TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','deb45c9ddefe39dd16eea3e2ad5349ba36750a4d9866b9b8fadeef05378c30e1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0142-chromyl-chloride','Chromyl chloride','September 2007, third printing','Publication 2005-149, PDF page 102',NULL,'14977-61-8','Chromyl chloride',NULL,'None available','Chlorochromic anhydride, Chromic oxychloride, Chromium chloride oxide, Chromium dichloride dioxide, Chromium dioxide dichloride, Chromium dioxychloride, Chromium oxychloride, Dichlorodioxochromium','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 102.
Formula: Cr(OCl)2
RTECS: GB5775000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca OSHA PEL: none 0.001 mg Cr(VI)/m3 See Appendix A, See Appendix C
Measurement methods: None available
Physical description: Deep-red liquid with a musty, burning, acrid odor. [Note: Fumes in moist air.]
Incompatibilities and reactivities: Water, combustible substances, halides, phosphorus, turpentine [Note: Reacts violently in water; forms chromic acid, chromic chloride, hydrochloric acid & chlorine. Corrodes common metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, upper resp sys; eye, skin burns [carc] TO: Eyes, skin, resp sys [lung cancer]
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 72','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0bec5e77109428edaea9868412ba7d7c0d7cb6169acac884cd343715e4ff57c1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0143-clopidol','Clopidol','September 2007, third printing','Publication 2005-149, PDF page 103',NULL,'2971-90-6','Clopidol',NULL,'NIOSH 0500, 0600','Coyden®; 3,5-Dichloro-2,6-dimethyl-4-pyridinol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 103.
Formula: C7H7Cl2NO
RTECS: UU7711500
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) ST 20 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: White to light-brown, crystalline solid.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, nose, throat; cough TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Fresh air C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','86fdca8ac964a7bedc7a3ce92d2ef1c46a024493e4482f3a27c969a521b9d787',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0144-coal-dust','Coal dust','September 2007, third printing','Publication 2005-149, PDF page 103',NULL,NULL,'Coal dust',NULL,'NIOSH 0600, 7500','Anthracite coal dust, Bituminous coal dust, Lignite coal dust','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 103.
RTECS: GF8281000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1 mg/m3 [measured according to MSHA method (CPSU)] TWA 0.9 mg/m3 [measured according to ISO/CEN/ACGIH criteria] See Appendix C (Coal Dust and Coal Mine Dust) OSHA PEL†: TWA 2.4 mg/m3 [respirable, < 5% SiO2] TWA (10 mg/m3)/(%SiO2 + 2) [respirable, > 5% SiO2] See Appendix C (Mineral Dusts) [Note: The Mine Safety and Health Administration (MSHA) PEL for respirable coal mine dust with < 5% silica is 2.0 mg/m3, or (10 mg/m3) / (% respirable quartz + 2) for coal dust with > 5% silica.]
Measurement methods: NIOSH 0600, 7500
Physical description: Dark-brown to black solid dispersed in air.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh SY: Chronic bron, decr pulm func, emphy TO: Resp sys
First aid: Breath: Fresh air 73','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b3bab72557bba8a7295636b06cba59533c2e1b7d1fb8995f2cbb7cc84cd009a3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0145-coal-tar-pitch-volatiles','Coal tar pitch volatiles','September 2007, third printing','Publication 2005-149, PDF page 104',NULL,'65996-93-2','Coal tar pitch volatiles',NULL,'OSHA 58','Synonyms vary depending upon the specific compound (e.g., pyrene, phenanthrene, acridine, chrysene, anthracene & benzo(a)pyrene). [Note: NIOSH considers coal tar, coal tar pitch, and creosote to be coal tar products.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 104.
RTECS: GF8655000
IDLH: Ca [80 mg/m3]
Exposure limits: NIOSH REL: Ca TWA 0.1 mg/m3 (cyclohexane-extractable fraction) See Appendix A See Appendix C OSHA PEL: TWA 0.2 mg/m3 (benzene-soluble fraction) [1910.1002] See Appendix C
Measurement methods: OSHA 58
Physical description: Black or dark-brown amorphous residue.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Derm, bron, [carc] TO: Resp sys, skin, bladder, kidneys [lung, kidney & skin cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','26e9fe135f0968b589eeb41820d1b73a0f445de4544b522f5166170143e8945e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0146-cobalt-carbonyl-as-co','Cobalt carbonyl (as Co)','September 2007, third printing','Publication 2005-149, PDF page 104',NULL,'10210-68-1','Cobalt carbonyl (as Co)',NULL,'None available','di-mu-Carbonylhexacarbonyldicobalt, Cobalt octacarbonyl, Cobalt tetracarbonyl dimer, Dicobalt carbonyl, Dicobalt Octacarbonyl, Octacarbonyldicobalt','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 104.
Formula: C8Co2O8
RTECS: GG0300000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 OSHA PEL†: none
Measurement methods: None available
Physical description: Orange to dark-brown, crystalline solid. [Note: The pure substance is white.]
Incompatibilities and reactivities: Air [Note: Decomposes on exposure to air or heat; stable in atmosphere of hydrogen & carbon monoxide.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, muc memb; cough, decr pulm func, wheez, dysp; in animals: liver, kidney inj, pulm edema TO: Eyes, skin, resp sys, blood, CNS
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed 74','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e9866d105921ffdc748f6e4dcb423bf96d1fc4669b222237393f219a1830bc05',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0147-cobalt-hydrocarbonyl-as-co','Cobalt hydrocarbonyl (as Co)','September 2007, third printing','Publication 2005-149, PDF page 105',NULL,'16842-03-8','Cobalt hydrocarbonyl (as Co)',NULL,'None available','Hydrocobalt tetracarbonyl, Tetracarbonylhydridocobalt, Tetracarbonylhydrocobalt','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 105.
Formula: HCo(CO)4
RTECS: GG0900000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 OSHA PEL†: none
Measurement methods: None available
Physical description: Gas with an offensive odor.
Incompatibilities and reactivities: Air [Note: Unstable gas that decomposes rapidly in air at room temperature to cobalt carbonyl & hydrogen.]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: In animals: irrit resp sys; dysp, cough, decr pulm func, pulm edema TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','93b5e79eae0aa596efbf1b8f8fbb1e7f9223f6e18dc522b5050572f5019cb3f0',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0148-cobalt-metal-dust-and-fume-as-co','Cobalt metal dust and fume (as Co)','September 2007, third printing','Publication 2005-149, PDF page 105',NULL,'7440-48-4','Cobalt metal dust and fume (as Co)',NULL,'NIOSH 7027, 7300, 7301, 7303, 9102 OSHA ID121, ID125G, ID213','Cobalt metal dust, Cobalt metal fume','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 105.
Formula: Co
RTECS: GF8750000
IDLH: 20 mg/m3 (as Co)
Exposure limits: NIOSH REL: TWA 0.05 mg/m3 OSHA PEL†: TWA 0.1 mg/m3
Measurement methods: NIOSH 7027, 7300, 7301, 7303, 9102 OSHA ID121, ID125G, ID213
Physical description: Odorless, silver-gray to black solid.
Incompatibilities and reactivities: Strong oxidizers, ammonium nitrate
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Cough, dysp, wheez, decr pulm func; low-wgt; derm; diffuse nodular fib; resp hypersensitivity, asthma TO: Skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed 75','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','71835fd50e19ae7209f193611a9ab0abb17302978e86bbeaed596d85f80cbddc',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0149-coke-oven-emissions','Coke oven emissions','September 2007, third printing','Publication 2005-149, PDF page 106',NULL,NULL,'Coke oven emissions',NULL,'OSHA 58','Synonyms vary depending upon the specific constituent.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 106.
RTECS: GH0346000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca TWA 0.2 mg/m3 (benzene-soluble fraction) See Appendix A See Appendix C OSHA PEL: [1910.1029] TWA 0.150 mg/m3 (benzene-soluble fraction)
Measurement methods: OSHA 58
Physical description: Emissions released during the carbonization of bituminous coal for the production of coke. [Note: See Appendix C for more information.]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, resp sys; cough, dysp, wheez; [carc] TO: Skin, resp sys, urinary sys [skin, lung, kidney & bladder cancer]
First aid: Eye: Irr immed Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ecb607a6b7f15180e29d9ab2f9593fa006a88cd8e0b17cd2bc5ab63f93c37b42',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0150-copper-dusts-and-mists-as-cu','Copper (dusts and mists, as Cu)','September 2007, third printing','Publication 2005-149, PDF page 106',NULL,'7440-50-8','Copper (dusts and mists, as Cu)',NULL,'NIOSH 7029, 7300, 7301, 7303, 9102 OSHA ID121, ID125G','Copper metal dusts, Copper metal fumes','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 106.
Formula: Cu
RTECS: GL5325000
IDLH: 100 mg/m3 (as Cu)
Exposure limits: NIOSH REL*: TWA 1 mg/m3 OSHA PEL*: TWA 1 mg/m3 [*Note: The REL and PEL also apply to other copper compounds (as Cu) except copper fume.]
Measurement methods: NIOSH 7029, 7300, 7301, 7303, 9102 OSHA ID121, ID125G
Physical description: Reddish, lustrous, malleable, odorless solid.
Incompatibilities and reactivities: Oxidizers, alkalis, sodium azide, acetylene
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose, pharynx; nasal septum perf; metallic taste; derm; in animals: lung, liver, kidney damage; anemia TO: Eyes, skin, resp sys, liver, kidneys (incr risk with Wilson''s disease)
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed 76','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','812341f8159270c48bb0213e697d650ab30289d590d62eb2ca52c7ffa18ae661',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0151-copper-fume-as-cu','Copper fume (as Cu)','September 2007, third printing','Publication 2005-149, PDF page 107',NULL,'1317-38-0','Copper fume (as Cu)',NULL,'NIOSH 7029, 7300, 7301, 7303 OSHA ID121, ID125G, ID206','Cu: Copper fume CuO: Black copper oxide fume, Copper monoxide fume, Copper(II) oxide fume, Cupric oxide fume [Note: Also see specific listing for Copper (dusts and mists).]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 107.
Formula: CuO/Cu
RTECS: GL7900000
IDLH: 100 mg/m3 (as Cu)
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 OSHA PEL: TWA 0.1 mg/m3
Measurement methods: NIOSH 7029, 7300, 7301, 7303 OSHA ID121, ID125G, ID206
Physical description: Finely divided black particulate dispersed in air. [Note: Exposure may occur in copper & brass plants and during the welding of copper alloys.]
Incompatibilities and reactivities: CuO: Acetylene, zirconium [Note: See Copper (dusts and mists) for properties of Copper metal.]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, upper resp sys; metal fume fever: chills, musc ache, nau, fever, dry throat, cough, lass; metallic or sweet taste; discoloration skin, hair TO: Eyes, skin, resp sys (incr risk with Wilson''s disease)
First aid: Breath: Resp support C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','10e775090431ffe6e4b147b20bc9bac7dc881bda210ec0ea2b36fbdb2bdbb54d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0152-cotton-dust-raw','Cotton dust (raw)','September 2007, third printing','Publication 2005-149, PDF page 107',NULL,NULL,'Cotton dust (raw)',NULL,'OSHA [1910.1043]','Raw cotton dust','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 107.
RTECS: GN2275000
IDLH: 100 mg/m3
Exposure limits: NIOSH REL: TWA <0.200 mg/m3 See Appendix C OSHA PEL: [Z-1-A & 1910.1043] See Appendix C
Measurement methods: OSHA [1910.1043]
Physical description: Colorless, odorless solid.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh SY: Byssinosis: chest tight, cough, wheez, dysp; decr FEV; bron; mal; fever, chills, upper resp symptoms after initial exposure TO: CVS, resp sys
First aid: Breath: Fresh air 77','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6ff59efd1f8b2150113a0d697a6a3f5d4f493537fb138f678aa2e6ad62587e1f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0153-crag-herbicide','Crag® herbicide','September 2007, third printing','Publication 2005-149, PDF page 108',NULL,'136-78-7','Crag® herbicide',NULL,'NIOSH S356 (II-5)','Crag® herbicide No. 1; 2-(2,4-Dichlorophenoxy)ethyl sodium sulfate; Sesone','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 108.
Formula: C6H3Cl2OCH2CH2OSO3Na
RTECS: KK4900000
IDLH: 500 mg/m3
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH S356 (II-5)
Physical description: Colorless to white crystalline, odorless solid. [herbicide]
Incompatibilities and reactivities: Strong oxidizers, acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin; liver, kidney damage; in animals: CNS effects, convuls TO: Eyes, skin, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Water wash prompt Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b126fed5cc5a31924a7231fea3deb6e88ebc03a9f19bbf2c1737d61d5485bc9d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0154-m-cresol','m-Cresol','September 2007, third printing','Publication 2005-149, PDF page 108',NULL,'108-39-4','m-Cresol',NULL,'NIOSH 2546 OSHA 32','meta-Cresol, 3-Cresol, m-Cresylic acid, 1-Hydroxy-3-methylbenzene, 3-Hydroxytoluene, 3-Methyl phenol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 108.
Formula: CH3C6H4OH
RTECS: GO6125000
IDLH: 250 ppm
Exposure limits: NIOSH REL: TWA 2.3 ppm (10 mg/m3) OSHA PEL: TWA 5 ppm (22 mg/m3) [skin]
Measurement methods: NIOSH 2546 OSHA 32
Physical description: Colorless to yellowish liquid with a sweet, tarry odor. [Note: A solid below 54°F.]
Incompatibilities and reactivities: Strong oxidizers, acids
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, muc memb; CNS effects: conf, depres, resp fail; dysp, irreg rapid resp, weak pulse; eye, skin burns; derm; lung, liver, kidney, pancreas damage TO: Eyes, skin, resp sys, CNS, liver, kidneys, pancreas, CVS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 78','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','248de4c4e79e1b9f877e5388a21d2f83d9b0d977d3e0983425836691c6b6dfa5',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0155-o-cresol','o-Cresol','September 2007, third printing','Publication 2005-149, PDF page 109',NULL,'95-48-7','o-Cresol',NULL,'NIOSH 2546 OSHA 32','ortho-Cresol, 2-Cresol, o-Cresylic acid, 1-Hydroxy-2-methylbenzene, 2-Hydroxytoluene, 2-Methyl phenol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 109.
Formula: CH3C6H4OH
RTECS: GO6300000
IDLH: 250 ppm
Exposure limits: NIOSH REL: TWA 2.3 ppm (10 mg/m3) OSHA PEL: TWA 5 ppm (22 mg/m3) [skin]
Measurement methods: NIOSH 2546 OSHA 32
Physical description: White crystals with a sweet, tarry odor. [Note: A liquid above 88°F.]
Incompatibilities and reactivities: Strong oxidizers, acids
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, muc memb; CNS effects: conf, depres, resp fail; dysp, irreg rapid resp, weak pulse; eye, skin burns; derm; lung, liver, kidney, pancreas damage TO: Eyes, skin, resp sys, CNS, liver, kidneys, pancreas, CVS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','fc59d14c0f54a352d69db8a3a7c4988cb4a2844892a4334292f9727d7157d656',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0156-p-cresol','p-Cresol','September 2007, third printing','Publication 2005-149, PDF page 109',NULL,'106-44-5','p-Cresol',NULL,'NIOSH 2546 OSHA 32','para-Cresol, 4-Cresol, p-Cresylic acid, 1-Hydroxy-4-methylbenzene, 4-Hydroxytoluene, 4-Methyl phenol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 109.
Formula: CH3C6H4OH
RTECS: GO6475000
IDLH: 250 ppm
Exposure limits: NIOSH REL: TWA 2.3 ppm (10 mg/m3) OSHA PEL: TWA 5 ppm (22 mg/m3) [skin]
Measurement methods: NIOSH 2546 OSHA 32
Physical description: Crystalline solid with a sweet, tarry odor. [Note: A liquid above 95°F.]
Incompatibilities and reactivities: Strong oxidizers, acids
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, muc memb; CNS effects: conf, depres, resp fail; dysp, irreg rapid resp, weak pulse; eye, skin burns; derm; lung, liver, kidney, pancreas damage TO: Eyes, skin, resp sys, CNS, liver, kidneys, pancreas, CVS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 79','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','97dce1502237665242678af77d0ef034da33565151a5589b85a78be09ca37101',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0157-crotonaldehyde','Crotonaldehyde','September 2007, third printing','Publication 2005-149, PDF page 110',NULL,'4170-30-3','Crotonaldehyde',NULL,'NIOSH 3516 OSHA 81','2-Butenal, β-Methyl acrolein, Propylene aldehyde','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 110.
Formula: CH3CH=CHCHO
RTECS: GP9499000
IDLH: 50 ppm
Exposure limits: NIOSH REL: TWA 2 ppm (6 mg/m3) See Appendix C (Aldehydes) OSHA PEL: TWA 2 ppm (6 mg/m3)
Measurement methods: NIOSH 3516 OSHA 81
Physical description: Water-white liquid with a suffocating odor. [Note: Turns pale-yellow on contact with air.]
Incompatibilities and reactivities: Caustics, ammonia, strong oxidizers, nitric acid, amines [Note: Polymerization may occur at elevated temperatures, such as in fire conditions.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, resp sys; in animals: dysp, pulm edema, irrit skin TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2b6f171e74ef53b2059b9bf4cdb670c472f9f2dc4102644aa42d917fb0896c71',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0158-crufomate','Crufomate','September 2007, third printing','Publication 2005-149, PDF page 110',NULL,'299-86-5','Crufomate',NULL,'NIOSH 0500 OSHA PV2015','4-t-Butyl-2-chlorophenylmethyl methylphosphoramidate, Dowco® 132, Ruelene®','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 110.
Formula: C12H19ClNO3P
RTECS: TB3850000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 mg/m3 ST 20 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 0500 OSHA PV2015
Physical description: White, crystalline solid in pure form. [pesticide] [Note: Commercial product is a yellow oil.]
Incompatibilities and reactivities: Strongly alkaline & strongly acidic media [Note: Unstable over long periods in aqueous preparations or above 140°F.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; wheez, dysp; blurred vision, lac; sweat; abdom cramps, diarr, nau, anor TO: Eyes, skin, resp sys, blood chol
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 80','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bf8c418cb5823b9794a7cc64e44442b9a756ad8586465fcc2f357fd1f1e0c2c6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0159-cumene','Cumene','September 2007, third printing','Publication 2005-149, PDF page 111',NULL,'98-82-8','Cumene',NULL,'NIOSH 1501','Cumol, Isopropyl benzene, 2-Phenyl propane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 111.
Formula: C6H5CH(CH3)2
RTECS: GR8575000
IDLH: 900 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 50 ppm (245 mg/m3) [skin] OSHA PEL: TWA 50 ppm (245 mg/m3) [skin]
Measurement methods: NIOSH 1501
Physical description: Colorless liquid with a sharp, penetrating, aromatic odor.
Incompatibilities and reactivities: Oxidizers, nitric acid, sulfur acid [Note: Forms cumene hydroperoxide upon long exposure to air.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, muc memb; derm; head, narco, coma TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2b34b120222b82e625cb9570e602a5b00500fae6f539703c7cc392c4beead154',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0160-cyanamide','Cyanamide','September 2007, third printing','Publication 2005-149, PDF page 111',NULL,'420-04-2','Cyanamide',NULL,'NIOSH 0500','Amidocyanogen, Carbimide, Carbodiimide, Cyanogen nitride, Hydrogen cyanamide [Note: Cyanamide is also a synonym for Calcium cyanamide.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 111.
Formula: NH2CN
RTECS: GS5950000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 2 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 0500
Physical description: Crystalline solid.
Incompatibilities and reactivities: Above 104°F: Moisture, acids, or alkalis; 1,2-phenylene diamine salts [Note: Polymerization may occur on evaporation of aqueous solutions.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; eye, skin burns; miosis, salv, lac, twitch; Antabuse-like effects TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 81','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2b6bba30abdb6e36d4d8e343c6c0e2e33a9ac7cc72b403fd3b231866fa88d2b7',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0161-cyanogen','Cyanogen','September 2007, third printing','Publication 2005-149, PDF page 112',NULL,'460-19-5','Cyanogen',NULL,'OSHA PV2104','Carbon nitride, Dicyan, Dicyanogen, Ethanedinitrile, Oxalonitrile','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 112.
Formula: NCCN
RTECS: GT1925000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 ppm (20 mg/m3) OSHA PEL†: none
Measurement methods: OSHA PV2104
Physical description: Colorless gas with a pungent, almond-like odor. [Note: Shipped as a liquefied compressed gas. Forms cyanide in the body.]
Incompatibilities and reactivities: Acids, water, strong oxidizers (e.g., dichlorine oxide, fluorine) [Note: Slowly hydrolyzed in water to form hydrogen cyanide, oxalic acid, or ammonia.]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, nose, upper resp sys; lac; cherry red lips, tachypnea, hypernea, bradycardia; head, convuls; dizz, loss of appetite, low-wgt; liquid: frostbite TO: Eyes, resp sys, CNS, CVS
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a077414f00e9e475caf08393ac73bc760079ec5690ef0cc334ef94b9464e0b96',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0162-cyanogen-chloride','Cyanogen chloride','September 2007, third printing','Publication 2005-149, PDF page 112',NULL,'506-77-4','Cyanogen chloride',NULL,'None available','Chlorcyan, Chlorine cyanide, Chlorocyanide, Chlorocyanogen','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 112.
Formula: ClCN
RTECS: GT2275000
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.3 ppm (0.6 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless gas or liquid (below 55°F) with an irritating odor. [Note: Shipped as a liquefied gas. A solid below 20°F. Forms cyanide in the body.]
Incompatibilities and reactivities: Water, acids, alkalis, ammonia, alcohols [Note: Can react very slowly with water to form hydrogen cyanide. May be stabilized to prevent polymerization.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs (liquid), Ing (liquid), Con (liquid) SY: Irrit eyes, upper resp sys; cough, delayed pulm edema; lass, head, dizz, conf, nau, vomit; irreg heartbeat; irrit skin (liquid) TO: Eyes, skin, resp sys, CNS, CVS
First aid: Eye: Irr immed Skin: Water wash immed (liquid) Breath: Resp support Swallow: Medical attention immed (liquid) 82','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2345d32510fd3142997b759914dfe7c8f6e6425acc1d89d2ae5a4f34c4862507',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0163-cyclohexane','Cyclohexane','September 2007, third printing','Publication 2005-149, PDF page 113',NULL,'110-82-7','Cyclohexane',NULL,'NIOSH 1500 OSHA 7','Benzene hexahydride, Hexahydrobenzene, Hexamethylene, Hexanaphthene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 113.
Formula: C6H12
RTECS: GU6300000
IDLH: 1300 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 300 ppm (1050 mg/m3) OSHA PEL: TWA 300 ppm (1050 mg/m3)
Measurement methods: NIOSH 1500 OSHA 7
Physical description: Colorless liquid with a sweet, chloroform-like odor. [Note: A solid below 44°F.]
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; drow; derm; narco, coma TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f806b6f87aed104aaee0b511495d93afd7aecd4a03a9025e9af48d066b837f0e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0164-cyclohexanethiol','Cyclohexanethiol','September 2007, third printing','Publication 2005-149, PDF page 113',NULL,'1569-69-3','Cyclohexanethiol',NULL,'None available','Cyclohexylmercaptan, Cyclohexylthiol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 113.
Formula: C6H11SH
RTECS: GV7525000
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.5 ppm (2.4 mg/m3) [15-minute] OSHA PEL: none
Measurement methods: None available
Physical description: Colorless liquid with a strong, offensive odor.
Incompatibilities and reactivities: Oxidizers, reducing agents, strong acids, alkali metals
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; head, dizz, lass, nau, vomit, convuls; cough, wheez, laryngitis, dysp TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed 83','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','27595bc00d3e6968afeae0ac8abdfce662b3f1de2581ec196a9f1d47113a1b28',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0165-cyclohexanol','Cyclohexanol','September 2007, third printing','Publication 2005-149, PDF page 114',NULL,'108-93-0','Cyclohexanol',NULL,'NIOSH 1402, 1405 OSHA 7','Anol, Cyclohexyl alcohol, Hexahydrophenol, Hexalin, Hydralin, Hydroxycyclohexane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 114.
Formula: C6H11OH
RTECS: GV7875000
IDLH: 400 ppm
Exposure limits: NIOSH REL: TWA 50 ppm (200 mg/m3) [skin] OSHA PEL†: TWA 50 ppm (200 mg/m3)
Measurement methods: NIOSH 1402, 1405 OSHA 7
Physical description: Sticky solid or colorless to light-yellow liquid (above 77°F) with a camphor-like odor.
Incompatibilities and reactivities: Strong oxidizers (such as hydrogen peroxide & nitric acid)
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; narco TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','be06b66acba814ab72ade849de8d04a5ede69ea31b5cc052b286187fc3ff5275',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0166-cyclohexanone','Cyclohexanone','September 2007, third printing','Publication 2005-149, PDF page 114',NULL,'108-94-1','Cyclohexanone',NULL,'NIOSH 1300, 2555 OSHA 1','Anone, Cyclohexyl ketone, Pimelic ketone','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 114.
Formula: C6H10O
RTECS: GW1050000
IDLH: 700 ppm
Exposure limits: NIOSH REL: TWA 25 ppm (100 mg/m3) [skin] OSHA PEL†: TWA 50 ppm (200 mg/m3)
Measurement methods: NIOSH 1300, 2555 OSHA 1
Physical description: Water-white to pale-yellow liquid with a peppermint- or acetone-like odor.
Incompatibilities and reactivities: Oxidizers, nitric acid
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, muc memb; head; narco, coma; derm; in animals: liver, kidney damage TO: Eyes, skin, resp sys, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed 84','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3535cce2e7fe7d07a4ad806077ecd4cfeffab09c21ec42e0374de22dc64f89a8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0167-cyclohexene','Cyclohexene','September 2007, third printing','Publication 2005-149, PDF page 115',NULL,'110-83-8','Cyclohexene',NULL,'NIOSH 1500 OSHA 7','Benzene tetrahydride, Tetrahydrobenzene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 115.
Formula: C6H10
RTECS: GW2500000
IDLH: 2000 ppm
Exposure limits: NIOSH REL: TWA 300 ppm (1015 mg/m3) OSHA PEL: TWA 300 ppm (1015 mg/m3)
Measurement methods: NIOSH 1500 OSHA 7
Physical description: Colorless liquid with a sweet odor.
Incompatibilities and reactivities: Strong oxidizers [Note: Forms explosive peroxides with oxygen upon storage.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; drow TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a1cfe389d41279efbfb340aa858f6dfd73a4b2a68646a68dc609d62837c0d38f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0168-cyclohexylamine','Cyclohexylamine','September 2007, third printing','Publication 2005-149, PDF page 115',NULL,'108-91-8','Cyclohexylamine',NULL,'NIOSH 2010 OSHA PV2016','Aminocyclohexane, Aminohexahydrobenzene, Hexahydroaniline, Hexahydrobenzenamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 115.
Formula: C6H11NH2
RTECS: GX0700000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 ppm (40 mg/m3) OSHA PEL†: none
Measurement methods: NIOSH 2010 OSHA PV2016
Physical description: Colorless or yellow liquid with a strong, fishy, amine-like odor.
Incompatibilities and reactivities: Oxidizers, organic compounds, acid anhydrides, acid chlorides, acids, lead [Note: Corrosive to copper, aluminum, zinc & galvanized steel.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, muc memb, resp sys; eye, skin burns; skin sens; cough, pulm edema; drow, dizz; diarr, nau, vomit TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 85','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','880df30299345d8f671e67a324b6bc74f52b1a7f7afc12a1b304721ad9170f49',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0169-cyclonite','Cyclonite','September 2007, third printing','Publication 2005-149, PDF page 116',NULL,'121-82-4','Cyclonite',NULL,'NIOSH 0500','Cyclotrimethylenetrinitramine; Hexahydro-1,3,5-trinitro-s-triazine; RDX; Trimethylenetrinitramine; 1,3,5-Trinitro-1,3,5-triazacyclohexane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 116.
Formula: C3H6N6O6
RTECS: XY9450000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1.5 mg/m3 ST 3 mg/m3 [skin] OSHA PEL†: none
Measurement methods: NIOSH 0500
Physical description: White, crystalline powder. [Note: A powerful high explosive.]
Incompatibilities and reactivities: Strong oxidizers, combustible materials, heat [Note: Detonates on contact with mercury fulminate.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; head, irrity, lass, tremor, nau, dizz, vomit, insom, convuls TO: Eyes, skin, CNS
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8b18b95cc20f8ec679ac7e7fee7b15bb7bc0050d7697227081accd49a455b1ed',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0170-cyclopentadiene','Cyclopentadiene','September 2007, third printing','Publication 2005-149, PDF page 116',NULL,'542-92-7','Cyclopentadiene',NULL,'NIOSH 2523','1,3-Cyclopentadiene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 116.
Formula: C5H6
RTECS: GY1000000
IDLH: 750 ppm
Exposure limits: NIOSH REL: TWA 75 ppm (200 mg/m3) OSHA PEL: TWA 75 ppm (200 mg/m3)
Measurement methods: NIOSH 2523
Physical description: Colorless liquid with an irritating, terpene-like odor.
Incompatibilities and reactivities: Strong oxidizers, fuming nitric acid, sulfuric acid [Note: Polymerizes to dicyclopentadiene upon standing.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose TO: Eyes, resp sys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed 86','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9b5fb5c297bcf5508d293c4386121ea8005789d3ff6d4fcd05974b3a5567dd50',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0171-cyclopentane','Cyclopentane','September 2007, third printing','Publication 2005-149, PDF page 117',NULL,'287-92-3','Cyclopentane',NULL,'None available','Pentamethylene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 117.
Formula: C5H10
RTECS: GY2390000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 600 ppm (1720 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless liquid with a mild, sweet odor.
Incompatibilities and reactivities: Strong oxidizers (e.g., chlorine, bromine, fluorine)
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; dizz, euph, inco, nau, vomit, stupor; dry, cracking skin TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed C','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','cf69734635ea6df14f10eecc342df24652feb61f15f0ba965c2f283060073798',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0172-cyhexatin','Cyhexatin','September 2007, third printing','Publication 2005-149, PDF page 117',NULL,'13121-70-5','Cyhexatin',NULL,'NIOSH 5504','TCHH, Tricyclohexylhydroxystannane, Tricyclohexylhydroxytin, Tricyclohexylstannium hydroxide, Tricyclohexyltin hydroxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 117.
Formula: (C6H11)3SnOH
RTECS: WH8750000
IDLH: 80 mg/m3 [25 mg/m3 (as Sn)]
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL†: TWA 0.32 mg/m3 [0.1 mg/m3 (as Sn)]
Measurement methods: NIOSH 5504
Physical description: Colorless to white, nearly odorless, crystalline powder. [insecticide]
Incompatibilities and reactivities: Strong oxidizers, ultraviolet light
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; head, dizz; sore throat, cough; abdom pain, vomit; skin burns, pruritus; in animals: liver, kidney damage TO: Eyes, skin, resp sys, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 87','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5ee8ecf42fedb60cff03ffb977f77bc9fd99b78f18fa90f39bf6765df46f443d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0173-2-4-d','2,4-D','September 2007, third printing','Publication 2005-149, PDF page 118',NULL,'94-75-7','2,4-D',NULL,'NIOSH 5001','Dichlorophenoxyacetic acid; 2,4-Dichlorophenoxyacetic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 118.
Formula: Cl2C6H3OCH2COOH
RTECS: AG6825000
IDLH: 100 mg/m3
Exposure limits: NIOSH REL: TWA 10 mg/m3 OSHA PEL: TWA 10 mg/m3
Measurement methods: NIOSH 5001
Physical description: White to yellow, crystalline, odorless powder. [herbicide]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Lass, stupor, hyporeflexia, musc twitch; convuls; derm; in animals: liver, kidney inj TO: Skin, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0a34515934557aa707fb92f29b313ac802bdb29604e442652e75ca027b3d3f22',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0174-ddt','DDT','September 2007, third printing','Publication 2005-149, PDF page 118',NULL,'50-29-3','DDT',NULL,'NIOSH S274 (II-3)','p,p''-DDT; Dichlorodiphenyltrichloroethane; 1,1,1-Trichloro-2,2-bis(p-chlorophenyl)ethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 118.
Formula: (C6H4Cl)2CHCCl3
RTECS: KJ3325000
IDLH: Ca [500 mg/m3]
Exposure limits: NIOSH REL: Ca TWA 0.5 mg/m3 See Appendix A OSHA PEL: TWA 1 mg/m3 [skin]
Measurement methods: NIOSH S274 (II-3)
Physical description: Colorless crystals or off-white powder with a slight, aromatic odor. [pesticide]
Incompatibilities and reactivities: Strong oxidizers, alkalis
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; pares tongue, lips, face; tremor; anxi, dizz, conf, mal, head, lass; convuls; paresis hands; vomit; [carc] TO: Eyes, skin, CNS, kidneys, liver, PNS [in animals: liver, lung & lymphatic tumors]
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed 88','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ab790c4780825ee1cfd04c59be17c3b293322b0bd500bb99404fc2050b0a6a04',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0175-decaborane','Decaborane','September 2007, third printing','Publication 2005-149, PDF page 119',NULL,'17702-41-9','Decaborane',NULL,'None available','Decaboron tetradecahydride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 119.
Formula: BB 10H14
RTECS: HD1400000
IDLH: 15 mg/m3
Exposure limits: NIOSH REL: TWA 0.3 mg/m3 (0.05 ppm) [skin] ST 0.9 mg/m3 (0.15 ppm) OSHA PEL†: TWA 0.3 mg/m3 (0.05 ppm) [skin]
Measurement methods: None available
Physical description: Colorless to white crystalline solid with an intense, bitter, chocolate-like odor.
Incompatibilities and reactivities: Oxidizers, water, halogenated compounds (especially carbon tetrachloride) [Note: May ignite SPONTANEOUSLY on exposure to air. Decomposes slowly in hot water.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Dizz, head, nau, drow; inco, local musc spasm, tremor, convuls; lass; in animals: dysp; lass; liver, kidney damage TO: CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4c602ebb9ddf2dede81d974e3c47fbebd6eaf2c1fafde27cbe21d1bd480a16fb',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0176-1-decanethiol','1-Decanethiol','September 2007, third printing','Publication 2005-149, PDF page 119',NULL,'143-10-2','1-Decanethiol',NULL,'None available','Decylmercaptan, n-Decylmercaptan, 1-Mercaptodecane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 119.
Formula: CH3(CH2)9SH
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.5 ppm (3.6 mg/m3) [15-minute] OSHA PEL: none
Measurement methods: None available
Physical description: Colorless liquid with a strong odor.
Incompatibilities and reactivities: Oxidizers, strong acids & bases, alkali metals, nitric acid
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; conf, dizz, head, drow, nau, vomit, lass, convuls TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed 89','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','782cf48b2483876c8fdc9a3eb8ce2f28ad360db9980e0f9e8f6ed6807a4c868f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0177-demeton','Demeton','September 2007, third printing','Publication 2005-149, PDF page 120',NULL,'8065-48-3','Demeton',NULL,'NIOSH 5514','O-O-Diethyl-O(and S)-2-(ethylthio)ethyl phosphorothioate mixture, Systox®','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 120.
Formula: (C2H5O)2PSOC2H4SC2H5
RTECS: TF3150000
IDLH: 10 mg/m3
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 [skin] OSHA PEL: TWA 0.1 mg/m3 [skin]
Measurement methods: NIOSH 5514
Physical description: Amber, oily liquid with a sulfur-like odor. [insecticide]
Incompatibilities and reactivities: Strong oxidizers, alkalis, water
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; miosis, ache eyes, rhin, head; chest tight, wheez, lar spasm, salv, cyan; anor, nau, vomit, abdom cramps, diarr; local sweat; musc fasc, lass, para; dizz, conf, ataxia; convuls, coma; low BP; card irreg TO: Eyes, skin, resp sys, CVS, CNS, blood chol
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','86556a4561a57427eb86340a9959d3e3bc38b4c92746a9fa5af43ae64ae16ad0',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0178-diacetone-alcohol','Diacetone alcohol','September 2007, third printing','Publication 2005-149, PDF page 120',NULL,'123-42-2','Diacetone alcohol',NULL,'NIOSH 1402, 1405 OSHA 7','Diacetone, 4-Hydroxy-4-methyl-2-pentanone, 2-Methyl-2-pentanol-4-one','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 120.
Formula: CH3COCH2C(CH3)2OH
RTECS: SA9100000
IDLH: 1800 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 50 ppm (240 mg/m3) OSHA PEL: TWA 50 ppm (240 mg/m3)
Measurement methods: NIOSH 1402, 1405 OSHA 7
Physical description: Colorless liquid with a faint, minty odor.
Incompatibilities and reactivities: Strong oxidizers, strong alkalis
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; corn damage; in animals: narco, liver damage TO: Eyes, skin, resp sys, CNS, liver
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed 90','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','dd99d4f752f41307a21aecc84d5390f93b0f44399e8faadf4840d905a7fe18fa',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0179-2-4-diaminoanisole-and-its-salts','2,4-Diaminoanisole (and its salts)','September 2007, third printing','Publication 2005-149, PDF page 121',NULL,'615-05-4','2,4-Diaminoanisole (and its salts)',NULL,'None available','1,3-Diamino-4-methoxybenzene; 4-Methoxy-1,3-benzene-diamine; 4-Methoxy-m-phenylene-diamine (Synonyms of salts vary depending upon the specific compound.)','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 121.
Formula: (NH2)2C6H3OCH3
RTECS: BZ8580500
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca Minimize occupational exposure (especially skin exposures) See Appendix A OSHA PEL: none
Measurement methods: None available
Physical description: Colorless solid (needles). [Note: The primary use (including its salts such as 2,4-diaminoanisole sulfate) is a component of hair & fur dye formulations.]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: In animals: irrit skin; thyroid, liver changes; terato effects; [carc] TO: Skin, thyroid, liver, repro sys [in animals: thyroid, liver, skin & lymphatic sys tumors]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','457de3b9dd85820aafdae2850ba8761c59b18f2e34df2ef36a963583c8f88c73',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0180-o-dianisidine','o-Dianisidine','September 2007, third printing','Publication 2005-149, PDF page 121',NULL,'119-90-4','o-Dianisidine',NULL,'NIOSH 5013 OSHA 71','Dianisidine; 3,3''-Dianisidine; 3,3''-Dimethoxybenzidine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 121.
Formula: (NH2C6H3OCH3)2
RTECS: DD0875000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A See Appendix C OSHA PEL: See Appendix C
Measurement methods: NIOSH 5013 OSHA 71
Physical description: Colorless crystals that turn a violet color on standing. [Note: Used as a basis for many dyes.]
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit skin; in animals: kidney, liver damage; thyroid, spleen changes; [carc] TO: Skin, kidneys, liver, thyroid, liver [in animals: bladder, liver, stomach & mammary gland tumors]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 91','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8b55cf9515d60e76759cff0a9bdeb7992d4a589aefb4c1df37021b81efd888a9',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0181-diazinon','Diazinon®','September 2007, third printing','Publication 2005-149, PDF page 122',NULL,'333-41-5','Diazinon®',NULL,'NIOSH 5600 OSHA 62','Basudin®; Diazide®; O,O-Diethyl-O-2-isopropyl-4-methyl-6-pyrimidinyl-phosphorothioate; Spectracide®','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 122.
Formula: C12H21N2O3PS
RTECS: TF3325000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 [skin] OSHA PEL†: none
Measurement methods: NIOSH 5600 OSHA 62
Physical description: Colorless liquid with a faint ester-like odor. [insecticide] [Note: Technical grade is pale to dark brown.]
Incompatibilities and reactivities: Strong acids & alkalis, copper-containing compounds [Note: Hydrolyzes slowly in water & dilute acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes; miosis, blurred vision; dizz, conf, lass, convuls; dysp; salv, abdom cramps, nau, vomit TO: Eyes, resp sys, CNS, CVS, blood chol
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','89f2bfb5a69618c8c3a1393bde71d5aa0c70c8850bada8b4f4dc7a1222b01898',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0182-diazomethane','Diazomethane','September 2007, third printing','Publication 2005-149, PDF page 122',NULL,'334-88-3','Diazomethane',NULL,'NIOSH 2515','Azimethylene, Azomethylene, Diazirine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 122.
Formula: CH2N2
RTECS: PA7000000
IDLH: 2 ppm
Exposure limits: NIOSH REL: TWA 0.2 ppm (0.4 mg/m3) OSHA PEL: TWA 0.2 ppm (0.4 mg/m3)
Measurement methods: NIOSH 2515
Physical description: Yellow gas with a musty odor. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Alkali metals, water, drying agents such as calcium arsenate [Note: May explode violently on heating, exposure to sunlight, or contact with rough edges such as ground glass.]
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Irrit eyes; cough, short breath; head, lass; flush skin, fever; chest pain, pulm edema, pneu; asthma; liquid: frostbite TO: Eyes, resp sys
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support 92','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9e9ca8e9aebcb8c968ededd0dc8b2b3bea209c792ed1f0f1beb944e32ee5cadd',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0183-diborane','Diborane','September 2007, third printing','Publication 2005-149, PDF page 123',NULL,'19287-45-7','Diborane',NULL,'NIOSH 6006','Boroethane, Boron hydride, Diboron hexahydride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 123.
Formula: BB 2H6
RTECS: HQ9275000
IDLH: 15 ppm
Exposure limits: NIOSH REL: TWA 0.1 ppm (0.1 mg/m3) OSHA PEL: TWA 0.1 ppm (0.1 mg/m3)
Measurement methods: NIOSH 6006
Physical description: Colorless gas with a repulsive, sweet odor. [Note: Usually shipped in pressurized cylinders diluted with hydrogen, argon, nitrogen, or helium.]
Incompatibilities and reactivities: Water, halogenated compounds, aluminum, lithium, oxidized surfaces, acids [Note: Will ignite spontaneously in moist air at room temperature. Reacts with water to form hydrogen & boric acid.]
Exposure routes, symptoms, and target organs: ER: Inh SY: Chest tight, precordial pain, short breath, nonproductive cough, nau; head, dizz, chills, fever, lass, tremor, musc fasc; in animals: liver, kidney damage; pulm edema; hemorr TO: Resp sys, CNS, liver, kidneys
First aid: Breath: Resp support D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0601b79fdcabaddb06aff7c4358d49fba5a05236717dcd8abf522244fe5a1045',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0184-1-2-dibromo-3-chloropropane','1,2-Dibromo-3-chloropropane','September 2007, third printing','Publication 2005-149, PDF page 123',NULL,'96-12-8','1,2-Dibromo-3-chloropropane',NULL,'None available','1-Chloro-2,3-dibromopropane; DBCP; Dibromochloropropane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 123.
Formula: CH2BrCHBrCH2Cl
RTECS: TX8750000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: [1910.1044] TWA 0.001 ppm
Measurement methods: None available
Physical description: Dense yellow or amber liquid with a pungent odor at high concentrations. [pesticide] [Note: A solid below 43°F.]
Incompatibilities and reactivities: Chemically-active metals such as aluminum, magnesium & tin alloys [Note: Corrosive to metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; drow; nau, vomit; pulm edema; liver, kidney inj; sterility; [carc] TO: Eyes, skin, resp sys, CNS, liver, kidneys, spleen, repro sys, digestive sys [in animals: cancer of the nasal cavity, tongue, pharynx, lungs, stomach, adrenal & mammary glands]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 93','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a93be0f34746c4947ee6fef793761e5d4ad64b36b4581de49dc08e8fbbedcd6c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0185-2-n-dibutylaminoethanol','2-N-Dibutylaminoethanol','September 2007, third printing','Publication 2005-149, PDF page 124',NULL,'102-81-8','2-N-Dibutylaminoethanol',NULL,'NIOSH 2007','Dibutylaminoethanol; 2-Dibutylaminoethanol; 2-Di-N-butylaminoethanol; 2-Di-N-butylaminoethyl alcohol; N,N-Dibutylethanolamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 124.
Formula: (C4H9)2NCH2CH2OH
RTECS: KK3850000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 2 ppm (14 mg/m3) [skin] OSHA PEL†: none
Measurement methods: NIOSH 2007
Physical description: Colorless liquid with a faint, amine-like odor.
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: In animals: irrit eyes, skin, nose; derm; skin, corn nec; low-wgt TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8ba1a0a2f854b98f9a40820ef3b9c4dab7fa438bc4ba29edb822d60f47e934a9',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0186-2-6-di-tert-butyl-p-cresol','2,6-Di-tert-butyl-p-cresol','September 2007, third printing','Publication 2005-149, PDF page 124',NULL,'128-37-0','2,6-Di-tert-butyl-p-cresol',NULL,'NIOSH P&CAM226 (II-1) OSHA PV2108','BHT; Butylated hydroxytoluene; Dibutylated hydroxytoluene; 4-Methyl-2,6-di-tert-butyl phenol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 124.
Formula: [C(CH3)3]2CH3C6H2OH
RTECS: GO7875000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH P&CAM226 (II-1) OSHA PV2108
Physical description: White to pale-yellow, crystalline solid with a slight, phenolic odor. [food preservative]
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin; in animals: decr growth rate, incr liver weight TO: Eyes, skin
First aid: Eye: Irr immed Skin: Soap wash Breath: Fresh air Swallow: Medical attention immed 94','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b6b020fec8eb33e52db15abb81dff7966575ddb75ac6d4b7efa3583b542a4531',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0187-dibutyl-phosphate','Dibutyl phosphate','September 2007, third printing','Publication 2005-149, PDF page 125',NULL,'107-66-4','Dibutyl phosphate',NULL,'NIOSH 5017','Dibutyl acid o-phosphate, Di-n-butyl hydrogen phosphate, Dibutyl phosphoric acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 125.
Formula: (C4H9O)2(OH)PO
RTECS: TB9605000
IDLH: 30 ppm
Exposure limits: NIOSH REL: TWA 1 ppm (5 mg/m3) ST 2 ppm (10 mg/m3) OSHA PEL†: TWA 1 ppm (5 mg/m3)
Measurement methods: NIOSH 5017
Physical description: Pale-amber, odorless liquid.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; head TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c59e937ad80709e2c29f3f360a494e9e17f7740881dad78593c94a062e57ffd0',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0188-dibutyl-phthalate','Dibutyl phthalate','September 2007, third printing','Publication 2005-149, PDF page 125',NULL,'84-74-2','Dibutyl phthalate',NULL,'NIOSH 5020 OSHA 104','DBP; Dibutyl-1,2-benzene-dicarboxylate; Di-n-butyl phthalate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 125.
Formula: C6H4(COOC4H9)2
RTECS: TI0875000
IDLH: 4000 mg/m3
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL: TWA 5 mg/m3
Measurement methods: NIOSH 5020 OSHA 104
Physical description: Colorless to faint-yellow, oily liquid with a slight, aromatic odor.
Incompatibilities and reactivities: Nitrates; strong oxidizers, alkalis & acids; liquid chlorine
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, upper resp sys, stomach TO: Eyes, resp sys, GI tract
First aid: Eye: Irr immed Skin: Wash regularly Breath: Resp support Swallow: Medical attention immed 95','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','cab50fb8701eb45cdb7f2324269076474cb2e4a59a860df4d0f430232f0c0dfd',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0189-dichloroacetylene','Dichloroacetylene','September 2007, third printing','Publication 2005-149, PDF page 126',NULL,'7572-29-4','Dichloroacetylene',NULL,'None available','DCA, Dichloroethyne [Note: DCA is a possible decomposition product of trichloroethylene or trichloroethane.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 126.
Formula: C2Cl2
RTECS: AP1080000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca C 0.1 ppm (0.4 mg/m3) See Appendix A OSHA PEL†: none
Measurement methods: None available
Physical description: Volatile oil with a disagreeable, sweetish odor. [Note: A gas above 90°F. DCA is not produced commercially.]
Incompatibilities and reactivities: Oxidizers, heat, shock
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Head, loss of appetite, nau, vomit, intense jaw pain, cranial nerve palsy; in animals: kidney, liver, brain inj; low-wgt; [carc] TO: CNS [in animals: kidney tumors]
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b34d461094cc70256b55b2e02b9286d3c19cc3ead847a5a4e61c650bfc42594f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0190-o-dichlorobenzene','o-Dichlorobenzene','September 2007, third printing','Publication 2005-149, PDF page 126',NULL,'95-50-1','o-Dichlorobenzene',NULL,'NIOSH 1003 OSHA 7','o-DCB; 1,2-Dichlorobenzene; ortho-Dichlorobenzene; o-Dichlorobenzol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 126.
Formula: C6H4Cl2
RTECS: CZ4500000
IDLH: 200 ppm
Exposure limits: NIOSH REL: C 50 ppm (300 mg/m3) OSHA PEL: C 50 ppm (300 mg/m3)
Measurement methods: NIOSH 1003 OSHA 7
Physical description: Colorless to pale-yellow liquid with a pleasant, aromatic odor. [herbicide]
Incompatibilities and reactivities: Strong oxidizers, aluminum, chlorides, acids, acid fumes
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose; liver, kidney damage; skin blisters TO: Eyes, skin, resp sys, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed 96','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ad8b6f551c247dd5d898ceb9677a856055d612251c7163c54927483b5494c987',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0191-p-dichlorobenzene','p-Dichlorobenzene','September 2007, third printing','Publication 2005-149, PDF page 127',NULL,'106-46-7','p-Dichlorobenzene',NULL,'NIOSH 1003 OSHA 7','p-DCB; 1,4-Dichlorobenzene; para-Dichlorobenzene; Dichlorocide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 127.
Formula: C6H4Cl2
RTECS: CZ4550000
IDLH: Ca [150 ppm]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL†: TWA 75 ppm (450 mg/m3)
Measurement methods: NIOSH 1003 OSHA 7
Physical description: Colorless or white crystalline solid with a mothball-like odor. [insecticide]
Incompatibilities and reactivities: Strong oxidizers (such as chlorine or permanganate)
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Eye irrit, swell periorb; profuse rhinitis; head, anor, nau, vomit; low-wgt, jaun, cirr; in animals: liver, kidney inj; [carc] TO: Liver, resp sys, eyes, kidneys, skin [in animals: liver & kidney cancer]
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d4801100c19a2d7c3b341744f0240057acfb33982843ca04cf49c08cc15cafb6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0192-3-3-dichlorobenzidine-and-its-salts','3,3''-Dichlorobenzidine (and its salts)','September 2007, third printing','Publication 2005-149, PDF page 127',NULL,'91-94-1','3,3''-Dichlorobenzidine (and its salts)',NULL,'NIOSH 5509 OSHA 65','4,4''-Diamino-3,3''-dichlorobiphenyl; Dichlorobenzidine base; o,o''-Dichlorobenzidine; 3,3''-Dichlorobiphenyl-4,4''-diamine; 3,3''-Dichloro-4,4''-biphenyldiamine; 3,3''-Dichloro-4,4''-diaminobiphenyl','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 127.
Formula: NH2ClC6H3C6H3ClNH2
RTECS: DD0525000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: [1910.1007] See Appendix B
Measurement methods: NIOSH 5509 OSHA 65
Physical description: Gray to purple, crystalline solid.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Skin sens, derm; head, dizz; caustic burns; frequent urination, dysuria; hema; GI upset; upper resp infection; [carc] TO: Bladder, liver, lung, skin, GI tract [in animals: liver & bladder cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 97','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c94f9eb090d1b2bb35cbb108343a1d8debbaaa9b29f93e87d2901a00a30e4b21',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0193-dichlorodifluoromethane','Dichlorodifluoromethane','September 2007, third printing','Publication 2005-149, PDF page 128',NULL,'75-71-8','Dichlorodifluoromethane',NULL,'NIOSH 1018','Difluorodichloromethane, Fluorocarbon 12, Freon® 12, Genetron® 12, Halon® 122, Propellant 12, Refrigerant 12','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 128.
Formula: CCl2F2
RTECS: PA8200000
IDLH: 15,000 ppm
Exposure limits: NIOSH REL: TWA 1000 ppm (4950 mg/m3) OSHA PEL: TWA 1000 ppm (4950 mg/m3)
Measurement methods: NIOSH 1018
Physical description: Colorless gas with an ether-like odor at extremely high concentrations. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Chemically-active metals such as sodium, potassium, calcium, powdered aluminum, zinc & magnesium
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Dizz, tremor, asphy, uncon, card arrhy, card arrest; liquid: frostbite TO: CVS, PNS
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','37fc52f4ceb02eb49d1b897a3b918769216e3f4dc102fea510c71fe02e6210db',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0194-1-3-dichloro-5-5-dimethylhydantoin','1,3-Dichloro-5,5-dimethylhydantoin','September 2007, third printing','Publication 2005-149, PDF page 128',NULL,'118-52-5','1,3-Dichloro-5,5-dimethylhydantoin',NULL,'None available','Dactin, DDH, Halane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 128.
Formula: C5H6Cl2N2O2
RTECS: MU0700000
IDLH: 5 mg/m3
Exposure limits: NIOSH REL: TWA 0.2 mg/m3 ST 0.4 mg/m3 OSHA PEL†: TWA 0.2 mg/m3
Measurement methods: None available
Physical description: White powder with a chlorine-like odor.
Incompatibilities and reactivities: Water, strong acids, easily oxidized materials such as ammonia salts & sulfides
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, muc memb, resp sys TO: Eyes, resp sys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed 98','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bb787f9f37ee4f3f5bfbbe4f11bc701e3c3f9aa11784e28ba8177099309aaf43',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0195-1-1-dichloroethane','1,1-Dichloroethane','September 2007, third printing','Publication 2005-149, PDF page 129',NULL,'75-34-3','1,1-Dichloroethane',NULL,'NIOSH 1003 OSHA 7','Asymmetrical dichloroethane; Ethylidene chloride; 1,1-Ethylidene dichloride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 129.
Formula: CHCl2CH3
RTECS: KI0175000
IDLH: 3000 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (400 mg/m3) See Appendix C (Chloroethanes) OSHA PEL: TWA 100 ppm (400 mg/m3)
Measurement methods: NIOSH 1003 OSHA 7
Physical description: Colorless, oily liquid with a chloroform-like odor.
Incompatibilities and reactivities: Strong oxidizers, strong caustics
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit skin; CNS depres; liver, kidney, lung damage TO: Skin, liver, kidneys, lungs, CNS
First aid: Eye: Irr immed Skin: Soap flush prompt Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','cc828938d052647e34d6f7425a20b3d2a6d2a46ba4d70b739b442a0bafaeb2af',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0196-1-2-dichloroethylene','1,2-Dichloroethylene','September 2007, third printing','Publication 2005-149, PDF page 129',NULL,'540-59-0','1,2-Dichloroethylene',NULL,'NIOSH 1003 OSHA 7','Acetylene dichloride, cis-Acetylene dichloride, trans-Acetylene dichloride, sym-Dichloroethylene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 129.
Formula: ClCH=CHCl
RTECS: KV9360000
IDLH: 1000 ppm
Exposure limits: NIOSH REL: TWA 200 ppm (790 mg/m3) OSHA PEL: TWA 200 ppm (790 mg/m3)
Measurement methods: NIOSH 1003 OSHA 7
Physical description: Colorless liquid (usually a mixture of the cis & trans isomers) with a slightly acrid, chloroform-like odor.
Incompatibilities and reactivities: Strong oxidizers, strong alkalis, potassium hydroxide, copper [Note: Usually contains inhibitors to prevent polymerization.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, resp sys; CNS depres TO: Eyes, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed 99','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d7ed8e09ea1f3d40b1de6ea6481671404782836bdfc7a2ccb6957276095da4f1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0197-dichloroethyl-ether','Dichloroethyl ether','September 2007, third printing','Publication 2005-149, PDF page 130',NULL,'111-44-4','Dichloroethyl ether',NULL,'NIOSH 1004 OSHA 7','bis(2-Chloroethyl)ether; 2,2''-Dichlorodiethyl ether, 2,2''-Dichloroethyl ether','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 130.
Formula: (ClCH2CH2)2O
RTECS: KN0875000
IDLH: Ca [100 ppm]
Exposure limits: NIOSH REL: Ca TWA 5 ppm (30 mg/m3) ST 10 ppm (60 mg/m3) [skin] See Appendix A OSHA PEL†: TWA 15 ppm (90 mg/m3) [skin]
Measurement methods: NIOSH 1004 OSHA 7
Physical description: Colorless liquid with a chlorinated solvent-like odor.
Incompatibilities and reactivities: Strong oxidizers [Note: Decomposes in presence of moisture to form hydrochloric acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit nose, throat, resp sys; lac; cough; nau, vomit; in animals: pulm edema; liver damage; [carc] TO: Eyes, resp sys, liver [in animals: liver tumors]
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','25a375ea6ed7be990ecbe53a65604343252f432a95c9e7938b2f54d431bf1680',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0198-dichloromonofluoromethane','Dichloromonofluoromethane','September 2007, third printing','Publication 2005-149, PDF page 130',NULL,'75-43-4','Dichloromonofluoromethane',NULL,'NIOSH 2516','Dichlorofluoromethane, Fluorodichloromethane, Freon® 21, Genetron® 21, Halon® 112, Refrigerant 21','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 130.
Formula: CHCl2F
RTECS: PA8400000
IDLH: 5000 ppm
Exposure limits: NIOSH REL: TWA 10 ppm (40 mg/m3) OSHA PEL†: TWA 1000 ppm (4200 mg/m3)
Measurement methods: NIOSH 2516
Physical description: Colorless gas with a slight, ether-like odor. [Note: A liquid below 48°F. Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Chemically-active metals such as sodium, potassium, calcium, powdered aluminum, zinc & magnesium; acid; acid fumes
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Asphy, card arrhy, card arrest; liquid: frostbite TO: Resp sys, CVS
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support 100','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5ec104659a7be117fe4d131e090323c4c1a771174a73f41541be908bdd619960',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0199-1-1-dichloro-1-nitroethane','1,1-Dichloro-1-nitroethane','September 2007, third printing','Publication 2005-149, PDF page 131',NULL,'594-72-9','1,1-Dichloro-1-nitroethane',NULL,'NIOSH 1601 OSHA 7','Dichloronitroethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 131.
Formula: CH3CCl2NO2
RTECS: KI0500000
IDLH: 25 ppm
Exposure limits: NIOSH REL: TWA 2 ppm (10 mg/m3) OSHA PEL†: C 10 ppm (60 mg/m3)
Measurement methods: NIOSH 1601 OSHA 7
Physical description: Colorless liquid with an unpleasant odor. [fumigant]
Incompatibilities and reactivities: Strong oxidizers [Note: Corrosive to iron in presence of moisture.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: irrit eyes, skin; liver, heart, kidney damage; pulm edema, hemorr TO: Eyes, skin, resp sys, liver, kidneys, CVS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','45452968dd2e3f3fbaae144fbe5d3919ba7361d0c054589a9f05f6484fc8259c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0200-1-3-dichloropropene','1,3-Dichloropropene','September 2007, third printing','Publication 2005-149, PDF page 131',NULL,'542-75-6','1,3-Dichloropropene',NULL,'None available','3-Chloroallyl chloride; DCP; 1,3-Dichloro-1-propene; 1,3-Dichloropropylene; Telone®','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 131.
Formula: ClHC=CHCH2Cl
RTECS: UC8310000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca TWA 1 ppm (5 mg/m3) [skin] See Appendix A OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless to straw-colored liquid with a sharp, sweet, irritating, chloroform-like odor. [insecticide] [Note: Exists as mixture of cis- & trans-isomers.]
Incompatibilities and reactivities: Aluminum, magnesium, halogens, oxidizers [Note: Epichlorohydrin may be added as a stabilizer.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; eye, skin burns; lac; head, dizz; in animals; liver, kidney damage; [carc] TO: Eyes, skin, resp sys, CNS, liver, kidneys [in animals: cancer of the bladder, liver, lung & forestomach]
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed 101','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','72b8bfd8ba444e9d93b6b85bbd97ae0134fbb6e1a0b844ac75c4f90f8274863c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0201-2-2-dichloropropionic-acid','2,2-Dichloropropionic acid','September 2007, third printing','Publication 2005-149, PDF page 132',NULL,'75-99-0','2,2-Dichloropropionic acid',NULL,'OSHA PV2017','Dalapon; 2,2-Dichloropropanoic acid; α,α-Dichloropropionic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 132.
Formula: CH3CCl2COOH
RTECS: UF0690000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1 ppm (6 mg/m3) OSHA PEL†: none
Measurement methods: OSHA PV2017
Physical description: Colorless liquid with an acrid odor. [herbicide] [Note: A white to tan powder below 46°F. The sodium salt, a white powder, is often used.]
Incompatibilities and reactivities: Metals [Note: Very corrosive to aluminum & copper alloys. Reacts slowly in water to form hydrochloric & pyruvic acids.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; skin burns; lass, loss of appetite, diarr, vomit, slowing of pulse; CNS depres TO: Eyes, skin, resp sys, GI tract, CNS
First aid: Eye: Irr immed Skin: Water wash immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','07f98c027770f32c710c2f7c5726776e9c760a802e1527949a3bc490e9a50cc3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0202-dichlorotetrafluoroethane','Dichlorotetrafluoroethane','September 2007, third printing','Publication 2005-149, PDF page 132',NULL,'76-14-2','Dichlorotetrafluoroethane',NULL,'NIOSH 1018','1,2-Dichlorotetrafluoroethane; Freon® 114; Genetron® 114; Halon® 242; Refrigerant 114','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 132.
Formula: CClF2CClF2
RTECS: KI1101000
IDLH: 15,000 ppm
Exposure limits: NIOSH REL: TWA 1000 ppm (7000 mg/m3) OSHA PEL: TWA 1000 ppm (7000 mg/m3)
Measurement methods: NIOSH 1018
Physical description: Colorless gas with a faint, ether-like odor at high concentrations. [Note: A liquid below 38°F. Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Chemically-active metals such as sodium, potassium, calcium, powdered aluminum, zinc & magnesium; acids; acid fumes
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Irrit resp sys; asphy; card arrhy, card arrest; liquid: frostbite TO: Resp sys, CVS
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support 102','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b6b40dcdd813312753054a1f594b2b0491446dfd971d0da4a5154213f61f999a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0203-dichlorvos','Dichlorvos','September 2007, third printing','Publication 2005-149, PDF page 133',NULL,'62-73-7','Dichlorvos',NULL,'NIOSH P&CAM295 (II-5) OSHA 62','DDVP; 2,2-Dichlorovinyl dimethyl phosphate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 133.
Formula: (CH3O)2P(O)OCH=CCl2
RTECS: TC0350000
IDLH: 100 mg/m3
Exposure limits: NIOSH REL: TWA 1 mg/m3 [skin] OSHA PEL: TWA 1 mg/m3 [skin]
Measurement methods: NIOSH P&CAM295 (II-5) OSHA 62
Physical description: Colorless to amber liquid with a mild, chemical odor. [Note: Insecticide that may be absorbed on a dry carrier.]
Incompatibilities and reactivities: Strong acids, strong alkalis [Note: Corrosive to iron & mild steel.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; miosis, ache eyes; rhin; head; chest tight, wheez, lar spasm, salv; cyan; anor, nau, vomit, diarr; sweat; musc fasc, para, dizz, ataxia; convuls; low BP, card irreg TO: Eyes, skin, resp sys, CVS, CNS, blood chol
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','da476f75072744f5bf8df75454b36f0e8bf85f505b87e3aa131fa86fc76dbb3d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0204-dicrotophos','Dicrotophos','September 2007, third printing','Publication 2005-149, PDF page 133',NULL,'141-66-2','Dicrotophos',NULL,'NIOSH 5600','Bidrin®, Carbicron®, 2-Dimethyl-cis-2-dimethylcarbamoyl-1-methylvinylphosphate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 133.
Formula: C8H16NO5P
RTECS: TC3850000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.25 mg/m3 [skin] OSHA PEL†: none
Measurement methods: NIOSH 5600
Physical description: Yellow-brown liquid with a mild, ester odor. [insecticide]
Incompatibilities and reactivities: Metals [Note: Corrosive to cast iron, mild steel, brass & stainless steel.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Head, nau, dizz, anxi, restless, musc twitch, lass, tremor, inco, vomit, abdom cramps, diarr; salv, sweat, lac, rhinitis; anor, mal TO: CNS, blood chol
First aid: Eye: Irr immed Skin: Water wash immed Breath: Resp support Swallow: Medical attention immed 103','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d6e89a3237e11f84bb40bee69119c23f1b45b695b032baf1e6b80eb61a7fbf5c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0205-dicyclopentadiene','Dicyclopentadiene','September 2007, third printing','Publication 2005-149, PDF page 134',NULL,'77-73-6','Dicyclopentadiene',NULL,'OSHA PV2098','Bicyclopentadiene; DCPD; 1,3-Dicyclopentadiene dimer; 3a,4,7,7a-Tetrahydro-4,7-methanoindene [Note: Exists in two stereoisomeric forms.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 134.
Formula: C10H12
RTECS: PC1050000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 ppm (30 mg/m3) OSHA PEL†: none
Measurement methods: OSHA PV2098
Physical description: Colorless, crystalline solid with a disagreeable, camphor-like odor. [Note: A liquid above 90°F.]
Incompatibilities and reactivities: Oxidizers [Note: Depolymerizes at boiling point and forms two molecules of cyclopentadiene. Must be inhibited and maintained under an inert atmosphere to prevent polymerization.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; inco, head; sneez, cough; skin blisters; in animals: kidney, lung damage TO: Eyes, skin, resp sys, CNS, kidneys
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0b656bb2d5fe88fd8584872019a5073c98b9f7dc3112d2d69c8367f1a5ebf311',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0206-dicyclopentadienyl-iron','Dicyclopentadienyl iron','September 2007, third printing','Publication 2005-149, PDF page 134',NULL,'102-54-5','Dicyclopentadienyl iron',NULL,'OSHA ID125G','bis(Cyclopentadienyl)iron, Ferrocene, Iron dicyclopentadienyl','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 134.
Formula: (C5H5)2Fe
RTECS: LK0700000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: OSHA ID125G
Physical description: Orange, crystalline solid with a camphor-like odor.
Incompatibilities and reactivities: Ammonium perchlorate, tetranitromethane, mercury(II) nitrate
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Possible irrit eyes, skin, resp sys; in animals: liver, RBC, testicular changes TO: Eyes, skin, resp sys, liver, blood, repro sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed 104','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3293e5606837a9f2d17aec23834cfa7468ec17c3bb96bcbdacbda745f49932de',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0207-dieldrin','Dieldrin','September 2007, third printing','Publication 2005-149, PDF page 135',NULL,'60-57-1','Dieldrin',NULL,'NIOSH S283 (II-3)','HEOD; 1,2,3,4,10,10-Hexachloro-6,7-epoxy-1,4,4a,5,6,7,8,8a-octahydro-1,4-endo,exo-5,8-dimethanonaphthalene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 135.
Formula: C12H8Cl6O
RTECS: IO1750000
IDLH: Ca [50 mg/m3]
Exposure limits: NIOSH REL: Ca TWA 0.25 mg/m3 [skin] See Appendix A OSHA PEL: TWA 0.25 mg/m3 [skin]
Measurement methods: NIOSH S283 (II-3)
Physical description: Colorless to light-tan crystals with a mild, chemical odor. [insecticide]
Incompatibilities and reactivities: Strong oxidizers, active metals such as sodium, strong acids, phenols
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Head, dizz; nau, vomit, mal, sweat; myoclonic limb jerks; clonic, tonic convuls; coma; [carc]; in animals: liver, kidney damage TO: CNS, liver, kidneys, skin [in animals: lung, liver, thyroid & adrenal gland tumors]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','dd6ba80549b965a47cfb58e9b0d19880a6a78f1a84364a537499aac5a8050698',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0208-diesel-exhaust','Diesel exhaust','September 2007, third printing','Publication 2005-149, PDF page 135',NULL,NULL,'Diesel exhaust',NULL,'NIOSH 2560, 5040','Synonyms vary depending upon the specific diesel exhaust component.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 135.
RTECS: HZ1755000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: none
Measurement methods: NIOSH 2560, 5040
Physical description: Appearance and odor vary depending upon the specific diesel exhaust component.
Incompatibilities and reactivities: Varies
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Eye irrit, pulm func changes; [carc] TO: Eyes, resp sys [in animals: lung tumors]
First aid: Breath: Resp support 105','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4c7199310778783e4ac4932e8c4818698cc32ea63c475aeb0b2f19204fecd1dd',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0209-diethanolamine','Diethanolamine','September 2007, third printing','Publication 2005-149, PDF page 136',NULL,'111-42-2','Diethanolamine',NULL,'NIOSH 3509 OSHA PV2018','DEA; Di(2-hydroxyethyl)amine; 2,2''-Dihydroxydiethyamine; Diolamine; bis(2-Hydroxyethyl)amine; 2,2''-Iminodiethanol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 136.
Formula: (HOCH2CH2)2NH
RTECS: KL2975000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 3 ppm (15 mg/m3) OSHA PEL†: none
Measurement methods: NIOSH 3509 OSHA PV2018
Physical description: Colorless crystals or a syrupy, white liquid (above 82°F) with a mild, ammonia-like odor.
Incompatibilities and reactivities: Oxidizers, strong acids, acid anhydrides, halides [Note: Reacts with CO2 in the air. Hygroscopic (i.e., absorbs moisture from the air). Corrosive to copper, zinc, and galvanized iron.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; eye burns, corn nec; skin burns; lac, cough, sneez TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3a10360410e5b03969a07197afc1a2ace4c87934b3eedf5d035ac169524d84bb',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0210-diethylamine','Diethylamine','September 2007, third printing','Publication 2005-149, PDF page 136',NULL,'109-89-7','Diethylamine',NULL,'NIOSH 2010 OSHA 41','Diethamine; N,N-Diethylamine; N-Ethylethanamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 136.
Formula: (C2H5)2NH
RTECS: HZ8750000
IDLH: 200 ppm
Exposure limits: NIOSH REL: TWA 10 ppm (30 mg/m3) ST 25 ppm (75 mg/m3) OSHA PEL†: TWA 25 ppm (75 mg/m3)
Measurement methods: NIOSH 2010 OSHA 41
Physical description: Colorless liquid with a fishy, ammonia-like odor.
Incompatibilities and reactivities: Strong oxidizers, strong acids, cellulose nitrate
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; in animals; myocardial degeneration TO: Eyes, skin, resp sys, CVS
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 106','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bf6c1e87aaca7a38ab9cbc568756218a942d5019a3198b62910f5bbfdc99fc5e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0211-2-diethylaminoethanol','2-Diethylaminoethanol','September 2007, third printing','Publication 2005-149, PDF page 137',NULL,'100-37-8','2-Diethylaminoethanol',NULL,'NIOSH 2007','Diethylaminoethanol; 2-Diethylaminoethyl alcohol; N,N-Diethylethanolamine; Diethyl-(2-hydroxyethyl)amine; 2-Hydroxytriethylamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 137.
Formula: (C2H5)2NCH2CH2OH
RTECS: KK5075000
IDLH: 100 ppm
Exposure limits: NIOSH REL: TWA 10 ppm (50 mg/m3) [skin] OSHA PEL: TWA 10 ppm (50 mg/m3) [skin]
Measurement methods: NIOSH 2007
Physical description: Colorless liquid with a nauseating, ammonia-like odor.
Incompatibilities and reactivities: Strong oxidizers, strong acids
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; nau, vomit TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6f5d5d9f85a28eddf2c312aa240d1322b1451054a395c8ee9f0560a3f64a37fd',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0212-diethylenetriamine','Diethylenetriamine','September 2007, third printing','Publication 2005-149, PDF page 137',NULL,'111-40-0','Diethylenetriamine',NULL,'NIOSH 2540 OSHA 60','N-(2-Aminoethyl)-1,2-ethanediamine; bis(2-Aminoethyl)amine; DETA; 2,2''-Diaminodiethylamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 137.
Formula: (NH2CH2CH2)2NH
RTECS: IE1225000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1 ppm (4 mg/m3) [skin] OSHA PEL†: none
Measurement methods: NIOSH 2540 OSHA 60
Physical description: Colorless to yellow liquid with a strong, ammonia-like odor. [Note: Hygroscopic (i.e., absorbs moisture from the air).]
Incompatibilities and reactivities: Oxidizers, strong acids, cellulose nitrate [Note: May form explosive complexes with silver, cobalt, or chromium compounds. Corrosive to aluminum, copper, brass & zinc.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, muc memb, upper resp sys; derm, skin sens; eye, skin nec; cough, dysp, pulm sens TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 107','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7f0c7b24d69d8f463dfd6acc40f862233573528be0c4bc58a79b82cc6ccaa269',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0213-diethyl-ketone','Diethyl ketone','September 2007, third printing','Publication 2005-149, PDF page 138',NULL,'96-22-0','Diethyl ketone',NULL,'None available','DEK, Dimethylacetone, Ethyl ketone, Metacetone, 3-Pentanone, Propione','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 138.
Formula: CH3CH2COCH2CH3
RTECS: SA8050000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 200 ppm (705 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless liquid with an acetone-like odor.
Incompatibilities and reactivities: Strong oxidizers, alkalis, mineral acids, (hydrogen peroxide + nitric acid)
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb, resp sys; cough, sneez TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','291e7d39a25dea5c74bd080717a7d1c2cc090efa91d5d706c8755610f70519b3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0214-diethyl-phthalate','Diethyl phthalate','September 2007, third printing','Publication 2005-149, PDF page 138',NULL,'84-66-2','Diethyl phthalate',NULL,'OSHA 104','DEP, Diethyl ester of phthalic acid, Ethyl phthalate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 138.
Formula: C6H4(COOC2H5)2
RTECS: TI1050000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL†: none
Measurement methods: OSHA 104
Physical description: Colorless to water-white, oily liquid with a very slight, aromatic odor. [pesticide]
Incompatibilities and reactivities: Strong oxidizers, strong acids, nitric acid, permanganates, water
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; head, dizz, nau; lac; possible polyneur, vestibular dysfunc; pain, numb, lass, spasms in arms & legs; in animals: possible repro effects TO: Eyes, skin, resp sys, CNS, PNS, repro sys
First aid: Eye: Irr immed Skin: Wash regularly Breath: Resp support Swallow: Medical attention immed 108','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','76e132bf0ef3e55852f03f00548d8cdffaf6c04127f8cbff100c8c13f1e5f54a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0215-difluorodibromomethane','Difluorodibromomethane','September 2007, third printing','Publication 2005-149, PDF page 139',NULL,'75-61-6','Difluorodibromomethane',NULL,'NIOSH 1012 OSHA 7','Dibromodifluoromethane, Freon® 12B2, Halon® 1202','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 139.
Formula: CBr2F2
RTECS: PA7525000
IDLH: 2000 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (860 mg/m3) OSHA PEL: TWA 100 ppm (860 mg/m3)
Measurement methods: NIOSH 1012 OSHA 7
Physical description: Colorless, heavy liquid or gas (above 76°F) with a characteristic odor.
Incompatibilities and reactivities: Chemically-active metals such as sodium, potassium, calcium, powdered aluminum, zinc & magnesium
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: irrit resp sys; CNS symptoms; liver damage TO: Resp sys, CNS, liver
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6ab33b6ee9813489eb8408f51d1c3beee17b1b308ba887fb351add9a9f5c3071',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0216-diglycidyl-ether','Diglycidyl ether','September 2007, third printing','Publication 2005-149, PDF page 139',NULL,'2238-07-5','Diglycidyl ether',NULL,'None available','Diallyl ether dioxide; DGE; Di(2,3-epoxypropyl) ether; 2-Epoxypropyl ether; bis(2,3-Epoxypropyl) ether','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 139.
Formula: C6H10O3
RTECS: KN2350000
IDLH: Ca [10 ppm]
Exposure limits: NIOSH REL: Ca TWA 0.1 ppm (0.5 mg/m3) See Appendix A OSHA PEL†: C 0.5 ppm (2.8 mg/m3)
Measurement methods: None available
Physical description: Colorless liquid with a strong, irritating odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; skin burns; in animals: hemato sys, lung, liver, kidney damage; repro effects; [carc] TO: Eyes, skin, resp sys, repro sys [in animals: skin tumors]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 109','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','de6e85d0e00daf7075fde0bab648daec83652fc572f718a83321108e5e86b145',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0217-diisobutyl-ketone','Diisobutyl ketone','September 2007, third printing','Publication 2005-149, PDF page 140',NULL,'108-83-8','Diisobutyl ketone',NULL,'NIOSH 1300, 2555 OSHA 7','DIBK; sym-Diisopropyl acetone; 2,6-Dimethyl-4-heptanone; Isovalerone; Valerone','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 140.
Formula: [(CH3)2CHCH2]2CO
RTECS: MJ5775000
IDLH: 500 ppm
Exposure limits: NIOSH REL: TWA 25 ppm (150 mg/m3) OSHA PEL†: TWA 50 ppm (290 mg/m3)
Measurement methods: NIOSH 1300, 2555 OSHA 7
Physical description: Colorless liquid with a mild, sweet odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; head, dizz; derm; liver, kidney damage TO: Eyes, skin, resp sys, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c94a74b23de782f097d401f2874aa2925094b2774bb2fa502082ebe1a2969402',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0218-diisopropylamine','Diisopropylamine','September 2007, third printing','Publication 2005-149, PDF page 140',NULL,'108-18-9','Diisopropylamine',NULL,'NIOSH S141 (II-4)','DIPA, N-(1-Methylethyl)-2-propanamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 140.
Formula: [(CH3)2CH]2NH
RTECS: IM4025000
IDLH: 200 ppm
Exposure limits: NIOSH REL: TWA 5 ppm (20 mg/m3) [skin] OSHA PEL: TWA 5 ppm (20 mg/m3) [skin]
Measurement methods: NIOSH S141 (II-4)
Physical description: Colorless liquid with an ammonia- or fish-like odor.
Incompatibilities and reactivities: Strong oxidizers, strong acids
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; nau, vomit; head; vis dist TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water wash immed Breath: Resp support Swallow: Medical attention immed 110','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6c1317fd2bf878362adc1a0d6abf769410c27d14973ed2dcf121de4842eae64a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0219-dimethyl-acetamide','Dimethyl acetamide','September 2007, third printing','Publication 2005-149, PDF page 141',NULL,'127-19-5','Dimethyl acetamide',NULL,'NIOSH 2004','N,N-Dimethyl acetamide; DMAC','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 141.
Formula: CH3CON(CH3)2
RTECS: AB7700000
IDLH: 300 ppm
Exposure limits: NIOSH REL: TWA 10 ppm (35 mg/m3) [skin] OSHA PEL: TWA 10 ppm (35 mg/m3) [skin]
Measurement methods: NIOSH 2004
Physical description: Colorless liquid with a weak, ammonia- or fish-like odor.
Incompatibilities and reactivities: Carbon tetrachloride, other halogenated compounds when in contact with iron, oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit skin; jaun, liver damage; depres, drow, halu, delusions TO: Skin, liver, CNS
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','461a212164286cbaf1ff468544e6760dd1d94a00ecab6c6b12e59301b4e27dcd',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0220-dimethylamine','Dimethylamine','September 2007, third printing','Publication 2005-149, PDF page 141',NULL,'124-40-3','Dimethylamine',NULL,'NIOSH 2010 OSHA 34','Dimethylamine (anhydrous), N-Methylmethanamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 141.
Formula: (CH3)2NH
RTECS: IP8750000
IDLH: 500 ppm
Exposure limits: NIOSH REL: TWA 10 ppm (18 mg/m3) OSHA PEL: TWA 10 ppm (18 mg/m3)
Measurement methods: NIOSH 2010 OSHA 34
Physical description: Colorless gas with an ammonia- or fish-like odor. [Note: A liquid below 44°F. Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Strong oxidizers, chlorine, mercury, acraldehyde, fluorides, maleic anhydride, aluminum, brass, copper, zinc
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Irrit nose, throat; sneez, cough, dysp; pulm edema; conj; derm; liquid: frostbite TO: Eyes, skin, resp sys
First aid: Eye: Irr immed (liquid)/Frostbite Skin: Water flush immed (liquid)/Frostbite Breath: Resp support 111','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4f90d31395472ab3d260bad363f90df3e74ae6aedffa487fb560770e774260d0',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0221-4-dimethylaminoazobenzene','4-Dimethylaminoazobenzene','September 2007, third printing','Publication 2005-149, PDF page 142',NULL,'60-11-7','4-Dimethylaminoazobenzene',NULL,'NIOSH P&CAM284 (II-4)','Butter yellow; DAB; p-Dimethylaminoazobenzene; N,N-Dimethyl-4-aminoazobenzene; Methyl yellow','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 142.
Formula: C6H5NNC6H4N(CH3)2
RTECS: BX7350000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: [1910.1015] See Appendix B
Measurement methods: NIOSH P&CAM284 (II-4)
Physical description: Yellow, leaf-shaped crystals.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Enlarged liver; liver, kidney dist; contact derm; cough, wheez, dysp; bloody sputum; bronchial secretions; frequent urination, hema, dysuria; [carc] TO: Skin, resp sys, liver, kidneys, bladder [in animals: liver & bladder tumors]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','009fc75d1f6580fabc481a40eb035494f401e8aaa75d475d30ae136abe6c2383',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0222-bis-2-dimethylamino-ethyl-ether','bis(2-(Dimethylamino)ethyl)ether','September 2007, third printing','Publication 2005-149, PDF page 142',NULL,'3033-62-3','bis(2-(Dimethylamino)ethyl)ether',NULL,'None available','NIAX® A99; NIAX® Catalyst A1; 2,2''-Oxybis(N,N-dimethyl ethylamine) [Note: A component (5%) of NIAX® Catalyst ESN, along with dimethylaminopropionitrile (95%).]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 142.
Formula: C8H20N2O
RTECS: KR9460000
IDLH: N.D.
Exposure limits: NIOSH REL: See Appendix C (NIAX® Catalyst ESN) OSHA PEL: See Appendix C (NIAX® Catalyst ESN)
Measurement methods: None available
Physical description: Liquid.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Possible urinary dist, neurological disorders; in animals: irrit eyes, skin TO: Eyes, skin, urinary tract, PNS
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 112','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','fd7b1ad5b98cb60d6a53662fe974d836721b23282267aa4cb683e67470ce6376',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0223-dimethylaminopropionitrile','Dimethylaminopropionitrile','September 2007, third printing','Publication 2005-149, PDF page 143',NULL,'1738-25-6','Dimethylaminopropionitrile',NULL,'None available','3-(Dimethylamino)propionitrile; N,N-Dimethylamino-3-propionitrile [Note: A component (95%) of NIAX® Catalyst ESN, along with bis(2-(dimethylamino)ethyl) ether (5%).]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 143.
Formula: (CH3)2NCH2CH2CN
RTECS: UG1575000
IDLH: N.D.
Exposure limits: NIOSH REL: See Appendix C (NIAX® Catalyst ESN) OSHA PEL: See Appendix C (NIAX® Catalyst ESN)
Measurement methods: None available
Physical description: Colorless liquid.
Incompatibilities and reactivities: Oxidizers [Note: Emits toxic oxides of nitrogen and cyanide fumes when heated to decomposition.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; urinary dist; neurological disorders; pins & needles in hands & feet; musc weak, lass, nau, vomit; decr nerve conduction in lower legs TO: Eyes, skin, CNS, urinary tract
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ff8de018c6aad48a042fd78d064882e63d652488fd79bcd50c6e3f4463f4a906',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0224-n-n-dimethylaniline','N,N-Dimethylaniline','September 2007, third printing','Publication 2005-149, PDF page 143',NULL,'121-69-7','N,N-Dimethylaniline',NULL,'NIOSH 2002 OSHA PV2064','N,N-Dimethylbenzeneamine; N,N-Dimethylphenylamine [Note: Also known as Dimethylaniline which is a correct synonym for Xylidine.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 143.
Formula: C6H5N(CH3)2
RTECS: BX4725000
IDLH: 100 ppm
Exposure limits: NIOSH REL: TWA 5 ppm (25 mg/m3) ST 10 ppm (50 mg/m3) [skin] OSHA PEL†: TWA 5 ppm (25 mg/m3) [skin]
Measurement methods: NIOSH 2002 OSHA PV2064
Physical description: Pale yellow, oily liquid with an amine-like odor. [Note: A solid below 36°F.]
Incompatibilities and reactivities: Strong oxidizers, strong acids, benzoyl peroxide
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Anoxia symptoms: cyan, lass, dizz, ataxia; methemo TO: Blood, kidneys, liver, CVS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 113','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d68244137828560a007658394c5a8d32ef17a83ab58db5f9f6ae9beb40c74a35',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0225-dimethyl-carbamoyl-chloride','Dimethyl carbamoyl chloride','September 2007, third printing','Publication 2005-149, PDF page 144',NULL,'79-44-7','Dimethyl carbamoyl chloride',NULL,'None available','Chloroformic acid dimethylamide; Dimethylcarbamic chloride; N,N-Dimethylcarbamoyl chloride; DMCC','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 144.
Formula: (CH3)2NCOCl
RTECS: FD4200000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: none
Measurement methods: None available
Physical description: Clear, colorless liquid.
Incompatibilities and reactivities: Acids, water [Note: Rapidly hydrolyzes in water to dimethylamine, carbon dioxide, and hydrogen chloride.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat, resp sys; eye, skin burns; cough, wheez, larnygitis, dysp; head, nau, vomit; liver inj; [carc] TO: Eyes, skin, resp sys, liver [in animals: nasal cancer]
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','33563c8718c70dbb097ad15a43b3fca77d1a424e2477634e92099023068b0e43',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0226-dimethyl-1-2-dibromo-2-2-dichlorethyl-phosphate','Dimethyl-1,2-dibromo-2,2- dichlorethyl phosphate','September 2007, third printing','Publication 2005-149, PDF page 144',NULL,'300-76-5','Dimethyl-1,2-dibromo-2,2- dichlorethyl phosphate',NULL,'None available','Dibrom®; 1,2-Dibromo-2,2-dichloroethyl dimethyl phosphate; Naled','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 144.
Formula: (CH3O)2P(O)OCHBrCBrCl2
RTECS: TB9450000
IDLH: 200 mg/m3
Exposure limits: NIOSH REL: TWA 3 mg/m3 [skin] OSHA PEL†: TWA 3 mg/m3
Measurement methods: None available
Physical description: Colorless to white solid or straw-colored liquid (above 80°F) with a slightly pungent odor. [insecticide]
Incompatibilities and reactivities: Strong oxidizers, acids, sunlight, water [Note: Corrosive to metals. Hydrolyzed in presence of water.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; miosis, lac; head; chest tight, wheez, lar spasm; salv; cyan; anor, nau, vomit, abdom cramp, diarr; lass, twitch, para; dizz, ataxia, convuls; low BP; card irreg TO: Eyes, skin, resp sys, CNS, CVS, blood chol
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 114','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f34f2cb1310925d2401de7e52b822564026a227935e5b839fafe08980da039a8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0227-dimethylformamide','Dimethylformamide','September 2007, third printing','Publication 2005-149, PDF page 145',NULL,'68-12-2','Dimethylformamide',NULL,'NIOSH 2004 OSHA 66','Dimethyl formamide; N,N-Dimethylformamide; DMF','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 145.
Formula: HCON(CH3)2
RTECS: LQ2100000
IDLH: 500 ppm
Exposure limits: NIOSH REL: TWA 10 ppm (30 mg/m3) [skin] OSHA PEL: TWA 10 ppm (30 mg/m3) [skin]
Measurement methods: NIOSH 2004 OSHA 66
Physical description: Colorless to pale-yellow liquid with a faint, amine-like odor.
Incompatibilities and reactivities: Carbon tetrachloride; other halogenated compounds when in contact with iron; strong oxidizers; alkyl aluminums; inorganic nitrates
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; nau, vomit, colic; liver damage, enlarged liver; high BP; face flush; derm; in animals: kidney, heart damage TO: Eyes, skin, resp sys, liver, kidneys, CVS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c545a0b25b93d0f033c44bff8def38ac6306a463406030325160ce048cfe55ae',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0228-1-1-dimethylhydrazine','1,1-Dimethylhydrazine','September 2007, third printing','Publication 2005-149, PDF page 145',NULL,'57-14-7','1,1-Dimethylhydrazine',NULL,'NIOSH 3515','Dimazine, DMH, UDMH, Unsymmetrical dimethylhydrazine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 145.
Formula: (CH3)2NNH2
RTECS: MV2450000
IDLH: Ca [15 ppm]
Exposure limits: NIOSH REL: Ca C 0.06 ppm (0.15 mg/m3) [2-hr] See Appendix A OSHA PEL: TWA 0.5 ppm (1 mg/m3) [skin]
Measurement methods: NIOSH 3515
Physical description: Colorless liquid with an ammonia- or fish-like odor.
Incompatibilities and reactivities: Oxidizers, halogens, metallic mercury, fuming nitric acid, hydrogen peroxide [Note: May ignite SPONTANEOUSLY in contact with oxidizers.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; choking, chest pain, dysp; drow; nau; anoxia; convuls; liver inj; [carc] TO: CNS, liver, GI tract, blood, resp sys, eyes, skin [in animals: tumors of the lungs, liver, blood vessels & intestines]
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 115','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a7b26ec182341109ad9e8a96df6a7344e29fa6f05002688dff6f74aef5b79a85',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0229-dimethylphthalate','Dimethylphthalate','September 2007, third printing','Publication 2005-149, PDF page 146',NULL,'131-11-3','Dimethylphthalate',NULL,'OSHA 104','Dimethyl ester of 1,2-benzenedicarboxylic acid; DMP','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 146.
Formula: C6H4(COOCH3)2
RTECS: TI1575000
IDLH: 2000 mg/m3
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL: TWA 5 mg/m3
Measurement methods: OSHA 104
Physical description: Colorless, oily liquid with a slight, aromatic odor. [Note: A solid below 42°F.]
Incompatibilities and reactivities: Nitrates; strong oxidizers, alkalis & acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, upper resp sys; stomach pain TO: Eyes, resp sys, GI tract
First aid: Eye: Irr prompt Skin: Wash regularly Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7a87d3c13dfe05e2291c9514c1d93379aee6d59cc5142b36e461866b55cf4da0',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0230-dimethyl-sulfate','Dimethyl sulfate','September 2007, third printing','Publication 2005-149, PDF page 146',NULL,'77-78-1','Dimethyl sulfate',NULL,'NIOSH 2524','Dimethyl ester of sulfuric acid, Dimethylsulfate, Methyl sulfate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 146.
Formula: (CH3)2SO4
RTECS: WS8225000
IDLH: Ca [7 ppm]
Exposure limits: NIOSH REL: Ca TWA 0.1 ppm (0.5 mg/m3) [skin] See Appendix A OSHA PEL†: TWA 1 ppm (5 mg/m3) [skin]
Measurement methods: NIOSH 2524
Physical description: Colorless, oily liquid with a faint, onion-like odor.
Incompatibilities and reactivities: Strong oxidizers, ammonia solutions [Note: Decomposes in water to sulfuric acid; corrosive to metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose; head; dizz; conj; photo; periorb edema; dysphonia, aphonia, dysphagia, productive cough; chest pain; dysp, cyan; vomit, diarr; dysuria; analgesia; fever; prot, hema; eye, skin burns; delirium; [carc] TO: Eyes, skin, resp sys, liver, kidneys, CNS [in animals: nasal & lung cancer]
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 116','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','35a984f686d2dde8f15d472718b2a3ed0c3b6d9394af0485b40edf173474c690',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0231-dinitolmide','Dinitolmide','September 2007, third printing','Publication 2005-149, PDF page 147',NULL,'148-01-6','Dinitolmide',NULL,'NIOSH 0500','3,5-Dinitro-o-toluamide; 2-Methyl-3,5-dinitrobenzamide; Zoalene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 147.
Formula: (NO2)2C6H2(CH3)CONH2
RTECS: XS4200000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 0500
Physical description: Yellowish, crystalline solid.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Contact eczema; in animals: methemo, liver changes TO: Skin, liver, blood
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4915922aba78215f9e24bbd8f5df38545441be184cd186160bbff8b9045b6b25',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0232-m-dinitrobenzene','m-Dinitrobenzene','September 2007, third printing','Publication 2005-149, PDF page 147',NULL,'99-65-0','m-Dinitrobenzene',NULL,'NIOSH S214 (II-4)','meta-Dinitrobenzene; 1,3-Dinitrobenzene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 147.
Formula: C6H4(NO2)2
RTECS: CZ7350000
IDLH: 50 mg/m3
Exposure limits: NIOSH REL: TWA 1 mg/m3 [skin] OSHA PEL: TWA 1 mg/m3 [skin]
Measurement methods: NIOSH S214 (II-4)
Physical description: Pale-white or yellow solid.
Incompatibilities and reactivities: Strong oxidizers, caustics, metals such as tin & zinc [Note: Prolonged exposure to fire and heat may result in an explosion due to SPONTANEOUS decomposition.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Anoxia, cyan; vis dist, central scotomas; bad taste, burning mouth, dry throat, thirst; yellowing hair, eyes, skin; anemia; liver damage TO: Eyes, skin, blood, liver, CVS, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 117','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4705cd405f4b65d3d1e61823b2e16c0b3c4432bd0c0f972b737bfd349dc23ace',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0233-o-dinitrobenzene','o-Dinitrobenzene','September 2007, third printing','Publication 2005-149, PDF page 148',NULL,'528-29-0','o-Dinitrobenzene',NULL,'NIOSH S214 (II-4)','ortho-Dinitrobenzene; 1,2-Dinitrobenzene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 148.
Formula: C6H4(NO2)2
RTECS: CZ7450000
IDLH: 50 mg/m3
Exposure limits: NIOSH REL: TWA 1 mg/m3 [skin] OSHA PEL: TWA 1 mg/m3 [skin]
Measurement methods: NIOSH S214 (II-4)
Physical description: Pale-white or yellow solid.
Incompatibilities and reactivities: Strong oxidizers, caustics, metals such as tin & zinc [Note: Prolonged exposure to fire and heat may result in an explosion due to SPONTANEOUS decomposition.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Anoxia, cyan; vis dist, central scotomas; bad taste, burning mouth, dry throat, thirst; yellowing hair, eyes, skin; anemia; liver damage TO: Eyes, skin, blood, liver, CVS, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d463f8b248fd22916731d077252e70740e85cf58b4f52b553b78af362b6a085d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0234-p-dinitrobenzene','p-Dinitrobenzene','September 2007, third printing','Publication 2005-149, PDF page 148',NULL,'100-25-4','p-Dinitrobenzene',NULL,'NIOSH S214 (II-4)','para-Dinitrobenzene; 1,4-Dinitrobenzene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 148.
Formula: C6H4(NO2)2
RTECS: CZ7525000
IDLH: 50 mg/m3
Exposure limits: NIOSH REL: TWA 1 mg/m3 [skin] OSHA PEL: TWA 1 mg/m3 [skin]
Measurement methods: NIOSH S214 (II-4)
Physical description: Pale-white or yellow solid.
Incompatibilities and reactivities: Strong oxidizers, caustics, metals such as tin & zinc [Note: Prolonged exposure to fire and heat may result in an explosion due to SPONTANEOUS decomposition.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Anoxia, cyan; vis dist, central scotomas; bad taste, burning mouth, dry throat, thirst; yellowing hair, eyes, skin; anemia; liver damage TO: Eyes, skin, blood, liver, CVS, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 118','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d6e523c32f201ed97e5e88036a52fa879992a00fae9a136e8c5433ec8a0fe78a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0235-dinitro-o-cresol','Dinitro-o-cresol','September 2007, third printing','Publication 2005-149, PDF page 149',NULL,'534-52-1','Dinitro-o-cresol',NULL,'NIOSH S166 (II-5)','4,6-Dinitro-o-cresol; 3,5-Dinitro-2-hydroxytoluene; 4,6-Dinitro-2-methyl phenol; DNC; DNOC','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 149.
Formula: CH3C6H2OH(NO2)2
RTECS: GO9625000
IDLH: 5 mg/m3
Exposure limits: NIOSH REL: TWA 0.2 mg/m3 [skin] OSHA PEL: TWA 0.2 mg/m3 [skin]
Measurement methods: NIOSH S166 (II-5)
Physical description: Yellow, odorless solid. [insecticide]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Sense of well being; head, fever, lass, profuse sweat, excess thirst, tacar, hyperpnea, cough, short breath, coma TO: CVS, endocrine sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4746cd0d6648620b0de1449d5a0d8d8d4ac7beac608cc6431be5598f82dfd9e3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0236-dinitrotoluene','Dinitrotoluene','September 2007, third printing','Publication 2005-149, PDF page 149',NULL,'25321-14-6','Dinitrotoluene',NULL,'OSHA 44','Dinitrotoluol, DNT, Methyldinitrobenzene [Note: Various isomers of DNT exist.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 149.
Formula: CH3C6H3(NO2)2
RTECS: XT1300000
IDLH: Ca [50 mg/m3]
Exposure limits: NIOSH REL: Ca TWA 1.5 mg/m3 [skin] See Appendix A OSHA PEL: TWA 1.5 mg/m3 [skin]
Measurement methods: OSHA 44
Physical description: Orange-yellow crystalline solid with a characteristic odor. [Note: Often shipped molten.]
Incompatibilities and reactivities: Strong oxidizers, caustics, metals such as tin & zinc [Note: Commercial grades will decompose at 482°F, with self-sustaining decomposition at 536°F.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Anoxia, cyan; anemia, jaun; repro effects; [carc] TO: Blood, liver, CVS, repro sys [in animals: liver, skin & kidney tumors]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 119','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9bbea5ca17b4a8dd5800d39e348369cad21cce63ce3db6992411f49e0b6c406d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0237-di-sec-octyl-phthalate','Di-sec octyl phthalate','September 2007, third printing','Publication 2005-149, PDF page 150',NULL,'117-81-7','Di-sec octyl phthalate',NULL,'NIOSH 5020','DEHP, Di(2-ethylhexyl)phthalate, DOP, bis-(2-Ethylhexyl)phthalate, Octyl phthalate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 150.
Formula: C24H38O4
RTECS: TI0350000
IDLH: Ca [5000 mg/m3]
Exposure limits: NIOSH REL: Ca D TWA 5 mg/m3 ST 10 mg/m3 See Appendix A OSHA PEL†: TWA 5 mg/m3
Measurement methods: NIOSH 5020
Physical description: Colorless, oily liquid with a slight odor.
Incompatibilities and reactivities: Nitrates; strong oxidizers, acids & alkalis
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, muc memb; in animals: liver damage; terato effects; [carc] TO: Eyes, resp sys, CNS, liver, repro sys, GI tract [in animals: liver tumors]
First aid: Eye: Irr immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','204fc86cdd2dd19390e8ba9f6e293bedba84b8b9ba4cea50f66cad5b04c37f95',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0238-dioxane','Dioxane','September 2007, third printing','Publication 2005-149, PDF page 150',NULL,'123-91-1','Dioxane',NULL,'NIOSH 1602 OSHA 7','Diethylene dioxide; Diethylene ether; Dioxan; p-Dioxane; 1,4-Dioxane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 150.
Formula: C4H8O2
RTECS: JG8225000
IDLH: Ca [500 ppm]
Exposure limits: NIOSH REL: Ca C 1 ppm (3.6 mg/m3) [30-minute] See Appendix A OSHA PEL†: TWA 100 ppm (360 mg/m3) [skin]
Measurement methods: NIOSH 1602 OSHA 7
Physical description: Colorless liquid or solid (below 53°F) with a mild, ether-like odor.
Incompatibilities and reactivities: Strong oxidizers, decaborane, triethynyl aluminum
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; drow, head; nau, vomit; liver damage; kidney failure; [carc] TO: Eyes, skin, resp sys, liver, kidneys [in animals: lung, liver & nasal cavity tumors]
First aid: Eye: Irr immed Skin: Water wash prompt Breath: Resp support Swallow: Medical attention immed 120','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','087285f572fda6182e2c2bf3044629cacb2fb2736d4b7f16e04fb85f83324dc3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0239-dioxathion','Dioxathion','September 2007, third printing','Publication 2005-149, PDF page 151',NULL,'78-34-2','Dioxathion',NULL,'None available','Delnav®; p-Dioxane-2,3-diyl ethyl phosphorodithioate; Dioxane phosphate; 2,3-p-Dioxanethiol-S,S-bis(O,O-diethyl phosphoro-dithioate); Navadel®','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 151.
Formula: C4H6O2[SPS(OC2H5)2]2
RTECS: TE3350000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.2 mg/m3 [skin] OSHA PEL†: none
Measurement methods: None available
Physical description: Viscous, brown, tan, or dark-amber liquid. [insecticide] [Note: Technical product is a mixture of cis- & trans-isomers.]
Incompatibilities and reactivities: Alkalis, iron or tin surfaces, heat
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; head, dizz, lass; rhin, chest tight; miosis; nau, vomit, abdom cramps, diarr, salv; musc fasc; conf, drow TO: Eyes, skin, resp sys, CNS, CVS, blood chol
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','fd6927469eabe2a4398ad2bf1e55882739f6a569c912fc89fd5aaa31dbc010ef',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0240-diphenyl','Diphenyl','September 2007, third printing','Publication 2005-149, PDF page 151',NULL,'92-52-4','Diphenyl',NULL,'NIOSH 2530 OSHA PV2022','Biphenyl, Phenyl benzene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 151.
Formula: C6H5C6H5
RTECS: DU8050000
IDLH: 100 mg/m3
Exposure limits: NIOSH REL: TWA 1 mg/m3 (0.2 ppm) OSHA PEL: TWA 1 mg/m3 (0.2 ppm)
Measurement methods: NIOSH 2530 OSHA PV2022
Physical description: Colorless to pale-yellow solid with a pleasant, characteristic odor. [fungicide]
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, throat; head, nau, lass, numb limbs; liver damage TO: Eyes, resp sys, liver, CNS
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 121','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','df3b949ba79234af2cb4fd8f121a75e6a461d47c8b16735b1c2ceb52cd9a0a79',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0241-diphenylamine','Diphenylamine','September 2007, third printing','Publication 2005-149, PDF page 152',NULL,'122-39-4','Diphenylamine',NULL,'OSHA 22, 78','Anilinobenzene, DPA, Phenylaniline, N-Phenylaniline, N-Phenylbenzenamine [Note: The carcinogen 4-Aminodiphenyl may be present as an impurity in the commercial product.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 152.
Formula: (C6H5)2NH
RTECS: JJ7800000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 OSHA PEL†: none
Measurement methods: OSHA 22, 78
Physical description: Colorless, tan, amber, or brown crystalline solid with a pleasant, floral odor. [fungicide]
Incompatibilities and reactivities: Oxidizers, hexachloromelamine, trichloromelamine
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, muc memb; eczema; tacar, hypertension; cough, sneez; methemo; incr BP, heart rate; prot, hema, bladder inj; in animals: terato effects TO: Eyes, skin, resp sys, CVS, blood, bladder, repro sys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b451c3d4d4e672ad8b98bacc48823ee0bc7da3c12add18c529a4409e7ee5e430',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0242-dipropylene-glycol-methyl-ether','Dipropylene glycol methyl ether','September 2007, third printing','Publication 2005-149, PDF page 152',NULL,'34590-94-8','Dipropylene glycol methyl ether',NULL,'NIOSH 2554, S69 (II-2)','Dipropylene glycol monomethyl ether, Dowanol® 50B','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 152.
Formula: CH3OC3H6OC3H6OH
RTECS: JM1575000
IDLH: 600 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (600 mg/m3) ST 150 ppm (900 mg/m3) [skin] OSHA PEL†: TWA 100 ppm (600 mg/m3) [skin]
Measurement methods: NIOSH 2554, S69 (II-2)
Physical description: Colorless liquid with a mild, ether-like odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose, throat; lass, dizz, head TO: Eyes, resp sys, CNS
First aid: Eye: Irr immed Skin: Water wash prompt Breath: Resp support Swallow: Medical attention immed 122','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9999bcc34197027b8ad3e105675b8799781ad2aaebc67df22899646c31b34479',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0243-dipropyl-ketone','Dipropyl ketone','September 2007, third printing','Publication 2005-149, PDF page 153',NULL,'123-19-3','Dipropyl ketone',NULL,'OSHA 7','Butyrone, DPK, 4-Heptanone, Heptan-4-one, Propyl ketone','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 153.
Formula: (CH3CH2CH2)2CO
RTECS: MJ5600000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 50 ppm (235 mg/m3) OSHA PEL†: none
Measurement methods: OSHA 7
Physical description: Colorless liquid with a pleasant odor.
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin; CNS depres, dizz, drow, decr breath; in animals: liver inj; narco TO: Eyes, skin, CNS, liver
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c6e9187b05a4db31418ad3f273a28bce5da1b341004080815ba4d69a4d3ca7be',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0244-diquat-diquat-dibromide','Diquat (Diquat dibromide)','September 2007, third printing','Publication 2005-149, PDF page 153',NULL,'85-00-7','Diquat (Diquat dibromide)',NULL,'None available','Diquat dibromide; 1,1''-Ethylene-2,2''-bipyridyllium dibromide [Note: Diquat is a cation (C12H12N2 ++; 1,1''-Ethylene-2,2-bipyridyllium ion). Various diquat salts are commercially available.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 153.
Formula: C12H12N2Br2
RTECS: JM5690000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.5 mg/m3 OSHA PEL†: none
Measurement methods: None available
Physical description: Dibromide salt: Yellow crystals. [herbicide] [Note: Commercial product may be found in a liquid concentrate or a solution.]
Incompatibilities and reactivities: Alkalis, UV light, basic solutions [Note: Concentrated diquat solutions corrode aluminum.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, muc memb, resp sys; rhin, epis; skin burns; nau, vomit, diarr, mal; kidney, liver inj; cough, chest pain, dysp, pulm edema; tremor, convuls; delayed healing of wounds TO: Eyes, skin, resp sys, kidneys, liver, CNS
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 123','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','24a311d1f1bffdf565aafb342c3d03a0ff69969b4b83c274490c9ac428f12ce8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0245-disulfiram','Disulfiram','September 2007, third printing','Publication 2005-149, PDF page 154',NULL,'97-77-8','Disulfiram',NULL,'None available','Antabuse®, bis(Diethylthiocarbamoyl) disulfide, Ro-Sulfiram®, TETD, Tetraethylthiuram disulfide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 154.
Formula: [(C2H5)2NCS]2S2
RTECS: JO1225000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 2 mg/m3 [Precautions should be taken to avoid concurrent exposure to ethylene dibromide.] OSHA PEL†: none
Measurement methods: None available
Physical description: White, yellowish, or light-gray powder with a slight odor. [fungicide]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; sens derm; lass, tremor, restless, head, dizz; metallic taste; peri neur; liver damage TO: Eyes, skin, resp sys, CNS, PNS, liver
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','1af4c66ab6d872705dcb5879bf339d09057f89616efa7433c86184b223c5110e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0246-disulfoton','Disulfoton','September 2007, third printing','Publication 2005-149, PDF page 154',NULL,'298-04-4','Disulfoton',NULL,'NIOSH 5600','O,O-Diethyl S-2-(ethylthio)-ethyl phosphorodithioate; Di-Syston®; Thiodemeton','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 154.
Formula: C8H19O2PS3
RTECS: TD9275000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 [skin] OSHA PEL†: none
Measurement methods: NIOSH 5600
Physical description: Oily, colorless to yellow liquid with a characteristic, sulfur odor. [insecticide] [Note: Technical product is a brown liquid.]
Incompatibilities and reactivities: Alkalis
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; nau, vomit, abdom cramps, diarr, salv; head, dizz, lass; rhin, chest tight; blurred vision, miosis; card irreg; musc fasc; dysp; eye, skin burns TO: Eyes, skin, resp sys, CNS, CVS, blood chol
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed 124','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0d11a2b1b4384daf7d10231a315fb43dd906bdf5b150dc345b87722c3623b56f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0247-diuron','Diuron','September 2007, third printing','Publication 2005-149, PDF page 155',NULL,'330-54-1','Diuron',NULL,'NIOSH 5601 OSHA PV2097','3-(3,4-Dichlorophenyl)-1,1-dimethylurea; Direx®; Karmex®','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 155.
Formula: C6H3Cl2NHCON(CH3)2
RTECS: YS8925000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 5601 OSHA PV2097
Physical description: White, odorless, crystalline solid. [herbicide]
Incompatibilities and reactivities: Strong acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; in animals: anemia, methemo TO: Eyes, skin, resp sys, blood
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed D','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','799ab3fbc0ab988d85ee13b478fe464cf47cb328e099c50da05590ee2afbfa19',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0248-divinyl-benzene','Divinyl benzene','September 2007, third printing','Publication 2005-149, PDF page 155',NULL,'1321-74-0','Divinyl benzene',NULL,'OSHA 89','Diethyl benzene, DVB, Vinylstyrene [Note: Commercial product contains all 3 isomers, but m-isomer predominates. Usually contains an inhibitor to prevent polymerization.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 155.
Formula: C6H4(HC=CH2)2
RTECS: CZ9370000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 ppm (50 mg/m3) OSHA PEL†: none
Measurement methods: OSHA 89
Physical description: Pale, straw-colored liquid.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; skin burns; in animals: CNS depres TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed 125','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','98a242913438e775e5856850d2c3f808a7beec56b033bf4ccf2426dab420ccf8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0249-1-dodecanethiol','1-Dodecanethiol','September 2007, third printing','Publication 2005-149, PDF page 156',NULL,'112-55-0','1-Dodecanethiol',NULL,'None available','Dodecyl mercaptan, 1-Dodecyl mercaptan, n-Dodecyl mercaptan, Lauryl mercaptan, n-Lauryl mercaptan, 1-Mercaptododecane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 156.
Formula: CH3(CH2)11SH
RTECS: JR3155000
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.5 ppm (4.1 mg/m3) [15-minute] OSHA PEL: none
Measurement methods: None available
Physical description: Colorless, water-white, or pale-yellow, oily liquid with a mild, skunk-like odor. [Note: A solid below 15°F.]
Incompatibilities and reactivities: Strong oxidizers & acids, strong bases, reducing agents, alkali metals, water, steam
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; cough; dizz, dysp, lass, conf, cyan; abdom pain, nau; skin sens TO: Eyes, skin, resp sys, CNS, blood
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed E','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6e3b5448ef5d5f687004724e4395792b205bcdae9579bf26f6682bd02afad333',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0250-emery','Emery','September 2007, third printing','Publication 2005-149, PDF page 156',NULL,'1302-74-5','Emery',NULL,'NIOSH 0500, 0600','Aluminum oxide, Aluminum trioxide, Corundum, Impure corundum, Natural aluminum oxide [Note: Emery is an impure variety of Al2O3 which may contain small impurities of iron, magnesium & silica Corundum is natural Al2O3.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 156.
Formula: Al2O3
RTECS: GN2310000
IDLH: N.D.
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: Odorless, white, crystalline powder.
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Breath: Fresh air Swallow: Medical attention immed 126','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5ff5953447deee87aaf35de302204dafb510f468cd5dac86763be3fba96fa525',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0251-endosulfan','Endosulfan','September 2007, third printing','Publication 2005-149, PDF page 157',NULL,'115-29-7','Endosulfan',NULL,'OSHA PV2023','Benzoepin; Endosulphan; 6,7,8,9,10-Hexachloro-1,5,5a,6,9,9a-hexachloro-6,9-methano-2,4,3-benzo-dioxathiepin-3-oxide; Thiodan®','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 157.
Formula: C9H6Cl6O3S
RTECS: RB9275000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 [skin] OSHA PEL†: none
Measurement methods: OSHA PV2023
Physical description: Brown crystals with a slight, sulfur dioxide odor. [insecticide] [Note: Technical product is a tan, waxy, isomer mixture.]
Incompatibilities and reactivities: Alkalis, acids, water [Note: Corrosive to iron. Hydrolyzes slowly on contact with water or decomposes in presence of alkalis and acids to form sulfur dioxide.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit skin; nau, conf, agitation, flushing, dry mouth, tremor, convuls, head; in animals: kidney, liver inj; decr testis weight TO: Skin, CNS, liver, kidneys, repro sys
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed E','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d856f80d1ba49664640cd1bcc61603904fa2e3912892ad92c118f9bb0b631f74',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0252-endrin','Endrin','September 2007, third printing','Publication 2005-149, PDF page 157',NULL,'72-20-8','Endrin',NULL,'NIOSH 5519','Hexadrin®, 1,2,3,4,10,10-Hexachloro-6,7-epoxy-1,4,4a,5,6,7,8,8a-octahydro-1,4-endo,endo-5,8-dimethanonaphthalene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 157.
Formula: C12H8Cl6O
RTECS: IO1575000
IDLH: 2 mg/m3
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 [skin] OSHA PEL: TWA 0.1 mg/m3 [skin]
Measurement methods: NIOSH 5519
Physical description: Colorless to tan, crystalline solid with a mild, chemical odor. [insecticide]
Incompatibilities and reactivities: Strong oxidizers, strong acids, parathion [Note: May emit hydrogen chloride & phosgene when heated or burned.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Epilep convuls; stupor, head, dizz; abdom discomfort, nau, vomit; insom; aggressiveness, conf; drow, lass; anor; in animals: liver damage TO: CNS, liver
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 127','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a85ec674ca31e56784e4378e6d137923ce17e983b37af6fc2ead32017e9cabf0',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0253-enflurane','Enflurane','September 2007, third printing','Publication 2005-149, PDF page 158',NULL,'13838-16-9','Enflurane',NULL,'OSHA 29, 103','2-Chloro-1-(difluoromethoxy)-1,1,2-trifluoroethane; 2-Chloro-1,1,2-trifluoroethyl difluoromethyl ether; Ethrane®','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 158.
Formula: CHF2OCF2CHClF
RTECS: KN6800000
IDLH: N.D.
Exposure limits: NIOSH REL*: C 2 ppm (15.1 mg/m3) [60-minute] [*Note: REL for exposure to waste anesthetic gas.] OSHA PEL: none
Measurement methods: OSHA 29, 103
Physical description: Clear, colorless liquid with a mild, sweet odor. [inhalation anesthetic]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes; CNS depres, analgesia, anes, convuls, resp depres TO: Eyes, CNS
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed E','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5b014589d0f2e697b9a3c0361fcef85b9755d2c38056db4076cb826a6ae72180',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0254-epichlorohydrin','Epichlorohydrin','September 2007, third printing','Publication 2005-149, PDF page 158',NULL,'106-89-8','Epichlorohydrin',NULL,'NIOSH 1010 OSHA 7','1-Chloro-2,3-epoxypropane; 2-Chloropropylene oxide; γ-Chloropropylene oxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 158.
Formula: C3H5OCl
RTECS: TX4900000
IDLH: Ca [75 ppm]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL†: TWA 5 ppm (19 mg/m3) [skin]
Measurement methods: NIOSH 1010 OSHA 7
Physical description: Colorless liquid with a slightly irritating, chloroform-like odor.
Incompatibilities and reactivities: Strong oxidizers, strong acids, certain salts, caustics, zinc, aluminum, water [Note: May polymerize in presence of strong acids and bases, particularly when hot.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin with deep pain; nau, vomit; abdom pain; resp distress, cough; cyan; repro effects; [carc] TO: Eyes, skin, resp sys, kidneys, liver, repro sys [in animals: nasal cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 128','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','48ea458373570068c4afe5b5249d584fbf00b1de14239dea154b45abb9bd68e3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0255-epn','EPN','September 2007, third printing','Publication 2005-149, PDF page 159',NULL,'2104-64-5','EPN',NULL,'NIOSH 5012','Ethyl p-nitrophenyl benzenethionophosphonate, O-Ethyl O-(4-nitrophenyl) phenylphosphonothioate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 159.
Formula: C14H14O4NSP
RTECS: TB1925000
IDLH: 5 mg/m3
Exposure limits: NIOSH REL: TWA 0.5 mg/m3 [skin] OSHA PEL: TWA 0.5 mg/m3 [skin]
Measurement methods: NIOSH 5012
Physical description: Yellow solid with an aromatic odor. [pesticide] [Note: A brown liquid above 97°F.]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; miosis, lac; rhin; head; chest tight, wheez, lar spasm; salv; cyan; anor, nau, abdom cramps, diarr; para, convuls; low BP, card irreg TO: Eyes, skin, resp sys, CVS, CNS, blood chol
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed E','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','237dfda829e31434b71777565dff71523ec941f789bcdb6cb713a664ea1d1cec',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0256-ethanolamine','Ethanolamine','September 2007, third printing','Publication 2005-149, PDF page 159',NULL,'141-43-5','Ethanolamine',NULL,'NIOSH 2007','2-Aminoethanol, β-Aminoethyl alcohol, Ethylolamine, 2-Hydroxyethylamine, Monoethanolamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 159.
Formula: NH2CH2CH2OH
RTECS: KJ5775000
IDLH: 30 ppm
Exposure limits: NIOSH REL: TWA 3 ppm (8 mg/m3) ST 6 ppm (15 mg/m3) OSHA PEL†: TWA 3 ppm (6 mg/m3)
Measurement methods: NIOSH 2007
Physical description: Colorless, viscous liquid or solid (below 51°F) with an unpleasant, ammonia-like odor.
Incompatibilities and reactivities: Strong oxidizers, strong acids, iron [Note: May attack copper, brass, and rubber.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; drow TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed 129','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','cb1f9ea45f9161c860f71808a3a4db56b69ce09e88ed054a217cd96c13b0cb17',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0257-ethion','Ethion','September 2007, third printing','Publication 2005-149, PDF page 160',NULL,'563-12-2','Ethion',NULL,'NIOSH 5600','O,O,O'',O''-Tetraethyl S,S''-methylene di(phosphorodithioate)','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 160.
Formula: [(C2H5O)2P(S)S]2CH2
RTECS: TE4550000
IDLH: N.D.
Exposure limits: NIOSH REL: 0.4 mg/m3 [skin] OSHA PEL†: none
Measurement methods: NIOSH 5600
Physical description: Colorless to amber-colored, odorless liquid. [insecticide] [Note: A solid below 10°F. The technical product has a very disagreeable odor.]
Incompatibilities and reactivities: Acids, alkalis
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; nau, vomit, abdom cramps, diarr, salv; head, dizz, lass; rhin, chest tight; blurred vision, miosis; card irreg; musc fasc; dysp TO: Eyes, skin, resp sys, CNS, CVS, blood chol
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','236f5c5d87c44a1b4d11b84f992b478f819706a27d2bfdfd1bd7d35b8aed6275',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0258-2-ethoxyethanol','2-Ethoxyethanol','September 2007, third printing','Publication 2005-149, PDF page 160',NULL,'110-80-5','2-Ethoxyethanol',NULL,'NIOSH 1403 OSHA 53, 79','Cellosolve®, EGEE, Ethylene glycol monoethyl ether','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 160.
Formula: C2H5OCH2CH2OH
RTECS: KK8050000
IDLH: 500 ppm
Exposure limits: NIOSH REL: TWA 0.5 ppm (1.8 mg/m3) [skin] OSHA PEL: TWA 200 ppm (740 mg/m3) [skin]
Measurement methods: NIOSH 1403 OSHA 53, 79
Physical description: Colorless liquid with a sweet, pleasant, ether-like odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: In animals: irrit eyes, resp sys; blood changes; liver, kidney, lung damage; repro, terato effects TO: Eyes, resp sys, blood, kidneys, liver, repro sys, hemato sys
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed 130','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ce760185f454133af66b923b0a93f58d4bbe570d7fd8a6177e1e04d5eda9fc90',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0259-2-ethoxyethyl-acetate','2-Ethoxyethyl acetate','September 2007, third printing','Publication 2005-149, PDF page 161',NULL,'111-15-9','2-Ethoxyethyl acetate',NULL,'NIOSH 1450 OSHA 53','Cellosolve® acetate, EGEEA, Ethylene glycol monoethyl ether acetate, Glycol monoethyl ether acetate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 161.
Formula: CH3COOCH2CH2OC2H5
RTECS: KK8225000
IDLH: 500 ppm
Exposure limits: NIOSH REL: TWA 0.5 ppm (2.7 mg/m3) [skin] OSHA PEL: TWA 100 ppm (540 mg/m3) [skin]
Measurement methods: NIOSH 1450 OSHA 53
Physical description: Colorless liquid with a mild odor.
Incompatibilities and reactivities: Nitrates; strong oxidizers, alkalis & acids
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose; vomit; kidney damage; para; in animals: repro, terato effects TO: Eyes, resp sys, GI tract, repro sys, hemato sys
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed E','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c57afca8b3cf55befd464ef2c0a07bb30d52e48f26a210772676318204dd52a5',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0260-ethyl-acetate','Ethyl acetate','September 2007, third printing','Publication 2005-149, PDF page 161',NULL,'141-78-6','Ethyl acetate',NULL,'NIOSH 1457 OSHA 7','Acetic ester, Acetic ether, Ethyl ester of acetic acid, Ethyl ethanoate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 161.
Formula: CH3COOC2H5
RTECS: AH5425000
IDLH: 2000 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 400 ppm (1400 mg/m3) OSHA PEL: TWA 400 ppm (1400 mg/m3)
Measurement methods: NIOSH 1457 OSHA 7
Physical description: Colorless liquid with an ether-like, fruity odor.
Incompatibilities and reactivities: Nitrates; strong oxidizers, alkalis & acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; narco; derm TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed 131','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','1bcad035c5ee6d494d50bbcaa3999979bc04002f03ae1c40a096699d7017423a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0261-ethyl-acrylate','Ethyl acrylate','September 2007, third printing','Publication 2005-149, PDF page 162',NULL,'140-88-5','Ethyl acrylate',NULL,'NIOSH 1450 OSHA 92','Ethyl acrylate (inhibited), Ethyl ester of acrylic acid, Ethyl propenoate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 162.
Formula: CH2=CHCOOC2H5
RTECS: AT0700000
IDLH: Ca [300 ppm]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL†: TWA 25 ppm (100 mg/m3) [skin]
Measurement methods: NIOSH 1450 OSHA 92
Physical description: Colorless liquid with an acrid odor.
Incompatibilities and reactivities: Oxidizers, peroxides, polymerizers, strong alkalis, moisture, chlorosulfonic acid [Note: Polymerizes readily unless an inhibitor such as hydroquinone is added.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; [carc] TO: Eyes, skin, resp sys [in animals: tumors of the forestomach]
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','80e7f7d0da0bc0e44185f149550ab2482bd445dced687661d691e052dd233e08',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0262-ethyl-alcohol','Ethyl alcohol','September 2007, third printing','Publication 2005-149, PDF page 162',NULL,'64-17-5','Ethyl alcohol',NULL,'NIOSH 1400 OSHA 100','Alcohol, Cologne spirit, Ethanol, EtOH, Grain alcohol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 162.
Formula: CH3CH2OH
RTECS: KQ6300000
IDLH: 3300 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 1000 ppm (1900 mg/m3) OSHA PEL: TWA 1000 ppm (1900 mg/m3)
Measurement methods: NIOSH 1400 OSHA 100
Physical description: Clear, colorless liquid with a weak, ethereal, vinous odor.
Incompatibilities and reactivities: Strong oxidizers, potassium dioxide, bromine pentafluoride, acetyl bromide, acetyl chloride, platinum, sodium
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose; head, drow, lass, narco; cough; liver damage; anemia; repro, terato effects TO: Eyes, skin, resp sys, CNS, liver, blood, repro sys
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Fresh air Swallow: Medical attention immed 132','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8515ab8df3d17f149b51ca1eac9c6cfd3f4b9ab7194b3c4dbcba70df181e902c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0263-ethylamine','Ethylamine','September 2007, third printing','Publication 2005-149, PDF page 163',NULL,'75-04-7','Ethylamine',NULL,'NIOSH S144 (II-3) OSHA 36','Aminoethane, Ethylamine (anhydrous), Monoethylamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 163.
Formula: CH3CH2NH2
RTECS: KH2100000
IDLH: 600 ppm
Exposure limits: NIOSH REL: TWA 10 ppm (18 mg/m3) OSHA PEL: TWA 10 ppm (18 mg/m3)
Measurement methods: NIOSH S144 (II-3) OSHA 36
Physical description: Colorless gas or water-white liquid (below 62°F) with an ammonia-like odor. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Strong acids; strong oxidizers; copper, tin & zinc in presence of moisture; cellulose nitrate; chlorine; hypochlorites
Exposure routes, symptoms, and target organs: ER: Inh, Abs (liquid), Ing (liquid), Con (liquid) SY: Irrit eyes, skin, resp sys; skin burns, derm TO: Eyes, skin, resp sys
First aid: Eye: Irr immed (liquid) Skin: Water flush immed (liquid) Breath: Resp support Swallow: Medical attention immed (liquid) E','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','131d3cda88fd081ad61c8fb6f584df74404237c5aaf6952ab4166b19446ef232',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0264-ethyl-benzene','Ethyl benzene','September 2007, third printing','Publication 2005-149, PDF page 163',NULL,'100-41-4','Ethyl benzene',NULL,'NIOSH 1501 OSHA 7, 1002','Ethylbenzol, Phenylethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 163.
Formula: CH3CH2C6H5
RTECS: DA0700000
IDLH: 800 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 100 ppm (435 mg/m3) ST 125 ppm (545 mg/m3) OSHA PEL†: TWA 100 ppm (435 mg/m3)
Measurement methods: NIOSH 1501 OSHA 7, 1002
Physical description: Colorless liquid with an aromatic odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; head; derm; narco, coma TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed 133','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','255e1db90f5abffafb1733b45dca325026f4a78b97bdb87cd9a9fdf7c5567753',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0265-ethyl-bromide','Ethyl bromide','September 2007, third printing','Publication 2005-149, PDF page 164',NULL,'74-96-4','Ethyl bromide',NULL,'NIOSH 1011 OSHA 7','Bromoethane, Monobromoethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 164.
Formula: CH3CH2Br
RTECS: KH6475000
IDLH: 2000 ppm
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: TWA 200 ppm (890 mg/m3)
Measurement methods: NIOSH 1011 OSHA 7
Physical description: Colorless to yellow liquid with an ether-like odor. [Note: A gas above 101°F.]
Incompatibilities and reactivities: Chemically-active metals such as sodium, potassium, calcium, powdered aluminum, zinc & magnesium
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; CNS depres; pulm edema; liver, kidney disease; card arrhy, card arrest TO: Eyes, skin, resp sys, liver, kidneys, CVS, CNS
First aid: Eye: Irr immed Skin: Soap flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','36f506132a3753794745a2b6d45888831025203c0437901355844681e6b2e429',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0266-ethyl-butyl-ketone','Ethyl butyl ketone','September 2007, third printing','Publication 2005-149, PDF page 164',NULL,'106-35-4','Ethyl butyl ketone',NULL,'NIOSH 1301, 2553 OSHA 7','Butyl ethyl ketone, 3-Heptanone','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 164.
Formula: CH3CH2CO[CH2]3CH3
RTECS: MJ5250000
IDLH: 1000 ppm
Exposure limits: NIOSH REL: TWA 50 ppm (230 mg/m3) OSHA PEL: TWA 50 ppm (230 mg/m3)
Measurement methods: NIOSH 1301, 2553 OSHA 7
Physical description: Colorless liquid with a powerful, fruity odor.
Incompatibilities and reactivities: Oxidizers, acetaldehyde, perchloric acid
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; head, narco, coma; derm TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush Breath: Resp support Swallow: Medical attention immed 134','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','797fb899e41932a9ebaeb3f7643c4f0936eb9383353618962f297e3b5656cbfc',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0267-ethyl-chloride','Ethyl chloride','September 2007, third printing','Publication 2005-149, PDF page 165',NULL,'75-00-3','Ethyl chloride',NULL,'NIOSH 2519','Chloroethane, Hydrochloric ether, Monochloroethane, Muriatic ether','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 165.
Formula: CH3CH2Cl
RTECS: KH7525000
IDLH: 3800 ppm [10%LEL]
Exposure limits: NIOSH REL: Handle with caution in the workplace. See Appendix C (Chloroethanes) OSHA PEL: TWA 1000 ppm (2600 mg/m3)
Measurement methods: NIOSH 2519
Physical description: Colorless gas or liquid (below 54°F) with a pungent, ether-like odor. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Chemically-active metals such as sodium, potassium, calcium, powdered aluminum, zinc & magnesium; oxidizers; water or steam [Note: Reacts with water to form hydrochloric acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs (liquid), Ing (liquid), Con SY: Inco, inebri; abdom cramps; card arrhy, card arrest; liver, kidney damage TO: Liver, kidneys, resp sys, CVS, CNS
First aid: Eye: Irr immed (liquid) Skin: Water flush prompt (liquid) Breath: Resp support Swallow: Medical attention immed (liquid) E','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','cae6a7fd45b0be96c87e48eb9d36e87d293319ec83497a952698317ab36824da',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0268-ethylene-chlorohydrin','Ethylene chlorohydrin','September 2007, third printing','Publication 2005-149, PDF page 165',NULL,'107-07-3','Ethylene chlorohydrin',NULL,'NIOSH 2513 OSHA 7','2-Chloroethanol, 2-Chloroethyl alcohol, Ethylene chlorhydrin','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 165.
Formula: CH2ClCH2OH
RTECS: KK0875000
IDLH: 7 ppm
Exposure limits: NIOSH REL: C 1 ppm (3 mg/m3) [skin] OSHA PEL†: TWA 5 ppm (16 mg/m3) [skin]
Measurement methods: NIOSH 2513 OSHA 7
Physical description: Colorless liquid with a faint, ether-like odor.
Incompatibilities and reactivities: Strong oxidizers, strong caustics, water or steam
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit muc memb; nau, vomit; dizz, inco; numb; vis dist; head; thirst; delirium; low BP; collapse, shock, coma; liver, kidney damage TO: Resp sys, liver, kidneys, CNS, CVS, eyes
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 135','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7f2549e66a4795510d14a548f19a792295a7096c4135b3112f005c78c4cecd8f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0269-ethylenediamine','Ethylenediamine','September 2007, third printing','Publication 2005-149, PDF page 166',NULL,'107-15-3','Ethylenediamine',NULL,'NIOSH 2540 OSHA 60','1,2-Diaminoethane; 1,2-Ethanediamine; Ethylenediamine (anhydrous)','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 166.
Formula: NH2CH2CH2NH2
RTECS: KH8575000
IDLH: 1000 ppm
Exposure limits: NIOSH REL: TWA 10 ppm (25 mg/m3) OSHA PEL: TWA 10 ppm (25 mg/m3)
Measurement methods: NIOSH 2540 OSHA 60
Physical description: Colorless, viscous liquid with an ammonia-like odor. [fungicide] [Note: A solid below 47°F.]
Incompatibilities and reactivities: Strong acids & oxidizers, carbon tetrachloride & other chlorinated organic compounds, carbon disulfide [Note: Corrosive to metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit nose, resp sys; sens derm; asthma; liver, kidney damage TO: Skin, resp sys, liver, kidneys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2224c4b55edd66c0e511db854fe3aa2c6d3dbac1c26a0206c60f0e73a4ec11f1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0270-ethylene-dibromide','Ethylene dibromide','September 2007, third printing','Publication 2005-149, PDF page 166',NULL,'106-93-4','Ethylene dibromide',NULL,'NIOSH 1008 OSHA 2','1,2-Dibromoethane; Ethylene bromide; Glycol dibromide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 166.
Formula: BrCH2CH2Br
RTECS: KH9275000
IDLH: Ca [100 ppm]
Exposure limits: NIOSH REL: Ca TWA 0.045 ppm C 0.13 ppm [15-minute] See Appendix A OSHA PEL: TWA 20 ppm C 30 ppm 50 ppm [5-minute maximum peak]
Measurement methods: NIOSH 1008 OSHA 2
Physical description: Colorless liquid or solid (below 50°F) with a sweet odor. [fumigant]
Incompatibilities and reactivities: Chemically-active metals such as sodium, potassium, calcium, hot aluminum & magnesium; liquid ammonia; strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; derm with vesic; liver, heart, spleen, kidney damage; repro effects; [carc] TO: Eyes, skin, resp sys, liver, kidneys, repro sys [in animals: skin & lung tumors]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 136','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','dfb74803a1bdbdd36940c5f3201e891c785e7a239b5dfdc64a325b0c8afe2ce7',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0271-ethylene-dichloride','Ethylene dichloride','September 2007, third printing','Publication 2005-149, PDF page 167',NULL,'107-06-2','Ethylene dichloride',NULL,'NIOSH 1003 OSHA 3','1,2-Dichloroethane; Ethylene chloride; Glycol dichloride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 167.
Formula: ClCH2CH2Cl
RTECS: KI0525000
IDLH: Ca [50 ppm]
Exposure limits: NIOSH REL: Ca TWA 1 ppm (4 mg/m3) ST 2 ppm (8 mg/m3) See Appendix A, See Appendix C (Chloroethanes) OSHA PEL†: TWA 50 ppm C 100 ppm 200 ppm [5-minute maximum peak in any 3 hours]
Measurement methods: NIOSH 1003 OSHA 3
Physical description: Colorless liquid with a pleasant, chloroform-like odor. [Note: Decomposes slowly, becomes acidic & darkens in color.]
Incompatibilities and reactivities: Strong oxidizers & caustics; chemically- active metals such as magnesium or aluminum powder, sodium & potassium; liquid ammonia [Note: Decomposes to vinyl chloride & HCl above 1112°F.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Abs, Con SY: Irrit eyes, corn opac; CNS depres; nau, vomit; derm; liver, kidney, CVS damage; [carc] TO: Eyes, skin, kidneys, liver, CNS, CVS [in animals: forestomach, mammary gland & circulatory sys cancer]
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed E','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e443710121766e927a2ee9f3b3eddcdead3b08d131fdfa44a7fd9869f1159aef',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0272-ethylene-glycol','Ethylene glycol','September 2007, third printing','Publication 2005-149, PDF page 167',NULL,'107-21-1','Ethylene glycol',NULL,'NIOSH 5523 OSHA PV2024','1,2-Dihydroxyethane; 1,2-Ethanediol; Glycol; Glycol alcohol; Monoethylene glycol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 167.
Formula: HOCH2CH2OH
RTECS: KW2975000
IDLH: N.D.
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: none
Measurement methods: NIOSH 5523 OSHA PV2024
Physical description: Clear, colorless, syrupy, odorless liquid. [antifreeze] [Note: A solid below 9°F.]
Incompatibilities and reactivities: Strong oxidizers, chromium trioxide, potassium permanganate, sodium peroxide [Note: Hygroscopic (i.e., absorbs moisture from the air).]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; nau, vomit, abdom pain, lass; dizz, stupor, convuls, CNS depres; skin sens TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water wash immed Breath: Resp support Swallow: Medical attention immed 137','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','eade2db0006c58cb1691820dae2a1e4d8657fd645acaa6ecf94b197f0f528e1b',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0273-ethylene-glycol-dinitrate','Ethylene glycol dinitrate','September 2007, third printing','Publication 2005-149, PDF page 168',NULL,'628-96-6','Ethylene glycol dinitrate',NULL,'NIOSH 2507 OSHA 43','EGDN; 1,2-Ethanediol dinitrate; Ethylene dinitrate; Ethylene nitrate; Glycol dinitrate; Nitroglycol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 168.
Formula: O2NOCH2CH2ONO2
RTECS: KW5600000
IDLH: 75 mg/m3
Exposure limits: NIOSH REL: ST 0.1 mg/m3 [skin] OSHA PEL†: C 0.2 ppm (1 mg/m3) [skin]
Measurement methods: NIOSH 2507 OSHA 43
Physical description: Colorless to yellow, oily, odorless liquid. [Note: An explosive ingredient (60-80%) in dynamite along with nitroglycerine (40-20%).]
Incompatibilities and reactivities: Acids, alkalis
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Throb head; dizz; nau, vomit, abdom pain; hypotension, flush, palp, angina; methemo; delirium, CNS depres; irrit skin; in animals: anemia; liver, kidney damage TO: Skin, CVS, blood, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','36dadd4af5d70786bcd5ecd6dec7d2f5466509796b11ef9c41354f6d5d0787f0',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0274-ethyleneimine','Ethyleneimine','September 2007, third printing','Publication 2005-149, PDF page 168',NULL,'151-56-4','Ethyleneimine',NULL,'NIOSH 3514','Aminoethylene, Azirane, Aziridine, Dimethyleneimine, Dimethylenimine, Ethylenimine, Ethylimine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 168.
Formula: C2H5N
RTECS: KX5075000
IDLH: Ca [100 ppm]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: [1910.1012] See Appendix B
Measurement methods: NIOSH 3514
Physical description: Colorless liquid with an ammonia-like odor. [Note: Usually contains inhibitors to prevent polymerization.]
Incompatibilities and reactivities: Polymerizes explosively in presence of acids [Note: Explosive silver derivatives may be formed with silver alloys (e.g., silver solder).]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; nau, vomit; head, dizz; pulm edema; liver, kidney damage; eye burns; skin sens; [carc] TO: Eyes, skin, resp sys, liver, kidneys [in animals: lung & liver tumors]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 138','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','650851fb920ef4fc486bb64114de74ec65030ee2f22036fc70b8a33e7df4870d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0275-ethylene-oxide','Ethylene oxide','September 2007, third printing','Publication 2005-149, PDF page 169',NULL,'75-21-8','Ethylene oxide',NULL,'NIOSH 1614, 3800 OSHA 30, 49, 50','Dimethylene oxide; 1,2-Epoxy ethane; Oxirane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 169.
Formula: C2H4O
RTECS: KX2450000
IDLH: Ca [800 ppm]
Exposure limits: NIOSH REL: Ca TWA <0.1 ppm (0.18 mg/m3) C 5 ppm (9 mg/m3) [10-min/day] See Appendix A OSHA PEL: [1910.1047] TWA 1 ppm 5 ppm [15-minute Excursion]
Measurement methods: NIOSH 1614, 3800 OSHA 30, 49, 50
Physical description: Colorless gas or liquid (below 51°F) with an ether-like odor.
Incompatibilities and reactivities: Strong acids, alkalis & oxidizers; chlorides of iron, aluminum & tin; oxides of iron & aluminum; water
Exposure routes, symptoms, and target organs: ER: Inh, Ing, (liquid), Con SY: Irrit eyes, skin, nose, throat; peculiar taste; head; nau, vomit, diarr; dysp, cyan, pulm edema; drow, lass, inco; EKG abnor; eye, skin burns (liq or high vap conc); liquid: frostbite; repro effects; [carc]; in animals: convuls; liver, kidney damage TO: Eyes, skin, resp sys, liver, CNS, blood, kidneys, repro sys [peritoneal cancer, leukemia]
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed (liquid) E','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','61b546e0b2e187a549090c6fed2390a71c492a8f713da947743d3d6c4af1d95b',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0276-ethylene-thiourea','Ethylene thiourea','September 2007, third printing','Publication 2005-149, PDF page 169',NULL,'96-45-7','Ethylene thiourea',NULL,'NIOSH 5011 OSHA 95','1,3-Ethylene-2-thiourea; N,N-Ethylenethiourea; ETU; 2-Imidazolidine-2-thione','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 169.
Formula: C3H6N2S
RTECS: NI9625000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca OSHA PEL: none Use encapsulated form. See Appendix A
Measurement methods: NIOSH 5011 OSHA 95
Physical description: White to pale-green, crystalline solid with a faint, amine odor. [Note: Used as an accelerator in the curing of polychloroprene & other elastomers.]
Incompatibilities and reactivities: Acrolein
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes; in animals: thickening of the skin; goiter; terato effects; [carc] TO: Eyes, skin, thyroid, repro sys [in animals: liver, thyroid & lymphatic sys tumors]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 139','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bafdb1d3bb176500906ea501c98485a48ed8cb02b3cb42eec66aba9b76e55950',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0277-ethyl-ether','Ethyl ether','September 2007, third printing','Publication 2005-149, PDF page 170',NULL,'60-29-7','Ethyl ether',NULL,'NIOSH 1610 OSHA 7','Diethyl ether, Diethyl oxide, Ethyl oxide, Ether, Solvent ether','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 170.
Formula: C2H5OC2H5
RTECS: KI5775000
IDLH: 1900 ppm [10%LEL]
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: TWA 400 ppm (1200 mg/m3)
Measurement methods: NIOSH 1610 OSHA 7
Physical description: Colorless liquid with a pungent, sweetish odor. [Note: A gas above 94°F.]
Incompatibilities and reactivities: Strong oxidizers, halogens, sulfur, sulfur compounds [Note: Tends to form explosive peroxides under influence of air and light.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; dizz, drow, head, excited, narco; nau, vomit TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','56332853e75b67a888f90c2fa50ff4d90e3901477c9ace49ce5a3e9035c2b4c4',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0278-ethyl-formate','Ethyl formate','September 2007, third printing','Publication 2005-149, PDF page 170',NULL,'109-94-4','Ethyl formate',NULL,'NIOSH 1452 OSHA 7','Ethyl ester of formic acid, Ethyl methanoate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 170.
Formula: CH3CH2OCHO
RTECS: LQ8400000
IDLH: 1500 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (300 mg/m3) OSHA PEL: TWA 100 ppm (300 mg/m3)
Measurement methods: NIOSH 1452 OSHA 7
Physical description: Colorless liquid with a fruity odor.
Incompatibilities and reactivities: Nitrates; strong oxidizers, alkalis & acids [Note: Decomposes slowly in water to form ethyl alcohol and formic acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, upper resp sys; in animals: narco TO: Eyes, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 140','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7a992ae3053ca29c97e5e457e7877d0fb557782f91834bdf49015392ef06957b',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0279-ethylidene-norbornene','Ethylidene norbornene','September 2007, third printing','Publication 2005-149, PDF page 171',NULL,'16219-75-3','Ethylidene norbornene',NULL,'None available','ENB, 5-Ethylidenebicyclo(2.2.1)hept-2-ene, 5-Ethylidene-2-norbornene [Note: Due to its reactivity, ENB may be stabilized with tert-butyl catechol.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 171.
Formula: C9H12
RTECS: RB9450000
IDLH: N.D.
Exposure limits: NIOSH REL: C 5 ppm (25 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless to white liquid with a turpentine-like odor.
Incompatibilities and reactivities: Oxygen [Note: ENB should be stored in a nitrogen atmosphere since it reacts with oxygen.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; head; cough, dysp; nau, vomit; olfactory, taste changes; chemical pneu (aspir liquid); in animals: liver, kidney, urogenital inj; bone marrow effects TO: Eyes, skin, resp sys, CNS, liver, kidneys, urogenital system, bone marrow
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed E','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','03e8878508ab5a3e160331d09fc9df414112fb58cdc4b2945bd0fedafea42eab',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0280-ethyl-mercaptan','Ethyl mercaptan','September 2007, third printing','Publication 2005-149, PDF page 171',NULL,'75-08-1','Ethyl mercaptan',NULL,'NIOSH 2542','Ethanethiol, Ethyl sulfhydrate, Mercaptoethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 171.
Formula: CH3CH2SH
RTECS: KI9625000
IDLH: 500 ppm
Exposure limits: NIOSH REL: C 0.5 ppm (1.3 mg/m3) [15-minute] OSHA PEL†: C 10 ppm (25 mg/m3)
Measurement methods: NIOSH 2542
Physical description: Colorless liquid with a strong, skunk-like odor. [Note: A gas above 95°F.]
Incompatibilities and reactivities: Strong oxidizers [Note: Reacts violently with calcium hypochlorite.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit muc memb; head, nau; in animals: inco, lass; liver, kidney damage; cyan; narco TO: Eyes, resp sys, liver, kidneys, blood
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 141','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','dbf2cfde32adafce82d9b3289eb2624e0212cca051f59ba15b8434a33af93907',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0281-n-ethylmorpholine','N-Ethylmorpholine','September 2007, third printing','Publication 2005-149, PDF page 172',NULL,'100-74-3','N-Ethylmorpholine',NULL,'NIOSH S146 (II-3)','4-Ethylmorpholine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 172.
Formula: C4H8ONCH2CH3
RTECS: QE4025000
IDLH: 100 ppm
Exposure limits: NIOSH REL: TWA 5 ppm (23 mg/m3) [skin] OSHA PEL†: TWA 20 ppm (94 mg/m3) [skin]
Measurement methods: NIOSH S146 (II-3)
Physical description: Colorless liquid with an ammonia-like odor.
Incompatibilities and reactivities: Strong acids, strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose, throat; vis dist: corn edema, blue-gray vision, colored haloes TO: Eyes, resp sys
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9b63e38437534853ecdf286a0e6c8decaf94b7c9430dff6e5db445f13a16663f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0282-ethyl-silicate','Ethyl silicate','September 2007, third printing','Publication 2005-149, PDF page 172',NULL,'78-10-4','Ethyl silicate',NULL,'NIOSH S264 (II-3)','Ethyl orthosilicate, Ethyl silicate (condensed), Tetraethoxysilane, Tetraethyl orthosilicate, Tetraethyl silicate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 172.
Formula: (C2H5)4SiO4
RTECS: VV9450000
IDLH: 700 ppm
Exposure limits: NIOSH REL: TWA 10 ppm (85 mg/m3) OSHA PEL†: TWA 100 ppm (850 mg/m3)
Measurement methods: NIOSH S264 (II-3)
Physical description: Colorless liquid with a sharp, alcohol-like odor.
Incompatibilities and reactivities: Strong oxidizers, water [Note: Reacts with water to form a silicone adhesive (a milky-white mass).]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose; in animals: lac; dysp, pulm edema; tremor, narco; liver, kidney damage; anemia TO: Eyes, resp sys, liver, kidneys, blood, skin
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed 142','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5990820cc6cd2c27f6d2fb739d5937d1365c634c424bd3ed2cb31f9e0d379adc',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0283-fenamiphos','Fenamiphos','September 2007, third printing','Publication 2005-149, PDF page 173',NULL,'22224-92-6','Fenamiphos',NULL,'NIOSH 5600','Ethyl 3-methyl-4-(methylthio)phenyl-(1-methylethyl)phosphoramidate, Nemacur®, Phenamiphos','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 173.
Formula: C13H22NO3PS
RTECS: TB3675000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 [skin] OSHA PEL†: none
Measurement methods: NIOSH 5600
Physical description: Off-white to tan, waxy solid. [insecticide] [Note: Found commercially as a granular ingredient (5-15%) or in an emulsifiable concentrate (400 g/l).]
Incompatibilities and reactivities: None reported [Note: May hydrolyze under alkaline conditions.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Nau, vomit, abdom cramps, diarr, salv; head, dizz, lass; rhin, chest tight; blurred vision, miosis; card irreg; musc fasc; dysp TO: Resp sys, CNS, CVS, blood chol
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed F','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','099cfda5c05ac8347e01221b07c98b90436d8a94dfeae22f09e0457ab9dc2f72',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0284-fensulfothion','Fensulfothion','September 2007, third printing','Publication 2005-149, PDF page 173',NULL,'115-90-2','Fensulfothion',NULL,'None available','Dasanit®; O,O-Diethyl O-(p-methylsulfinyl)phenyl)phosphorothioate; Terracur P®','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 173.
Formula: C11H17O4PS2
RTECS: TF3850000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 OSHA PEL†: none
Measurement methods: None available
Physical description: Brown liquid or yellow oil. [pesticide]
Incompatibilities and reactivities: Alkalis
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit skin; nau, vomit, abdom cramps, diarr, salv; head, dizz, lass; rhin, chest tight; blurred vision, miosis; card irreg; musc fasc; dys TO: Skin, resp sys, CNS, CVS, blood chol
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed 143','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','820170275dfd980a5015f94e535c151a3d80511604eb29bc50a28ff31e0d76d9',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0285-fenthion','Fenthion','September 2007, third printing','Publication 2005-149, PDF page 174',NULL,'55-38-9','Fenthion',NULL,'None available','Baytex; Entex; O,O-Dimethyl O-3-methyl-4-methylthiophenyl phosphorothioate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 174.
Formula: C10H15O3PS
RTECS: TF9625000
IDLH: N.D.
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless to brown liquid with a slight, garlic-like odor. [insecticide]
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Nau, vomit, abdom cramps, diarr, salv; head, dizz, lass; rhin, chest tight; blurred vision, miosis; card irregularities; musc fasc; dysp TO: Resp sys, CNS, CVS, plasma chol
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','07e8a30f59cc825800f651143d1267396e689b7c39b8909e661f1225546fa973',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0286-ferbam','Ferbam','September 2007, third printing','Publication 2005-149, PDF page 174',NULL,'14484-64-1','Ferbam',NULL,'NIOSH 0500','tris(Dimethyldithiocarbamato)iron, Ferric dimethyl dithiocarbamate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 174.
Formula: [(CH3)2NCS2]3Fe
RTECS: NO8750000
IDLH: 800 mg/m3
Exposure limits: NIOSH REL: TWA 10 mg/m3 OSHA PEL†: TWA 15 mg/m3
Measurement methods: NIOSH 0500
Physical description: Dark brown to black, odorless solid. [fungicide]
Incompatibilities and reactivities: Strong oxidizers, moisture
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, resp tract; derm; GI dist TO: Eyes, skin, resp sys, GI tract
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed 144','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','946cefa2f4a5f0859445d60aa95dbcde108b4d6d6ca514a2c7cd033eddfc2ac7',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0287-ferrovanadium-dust','Ferrovanadium dust','September 2007, third printing','Publication 2005-149, PDF page 175',NULL,'12604-58-9','Ferrovanadium dust',NULL,'OSHA ID121, ID125G','Ferrovanadium','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 175.
Formula: FeV
RTECS: LK2900000
IDLH: 500 mg/m3
Exposure limits: NIOSH REL*: TWA 1 mg/m3 ST 3 mg/m3 [*Note: The REL also applies to Vanadium metal and Vanadium carbide.] OSHA PEL†: TWA 1 mg/m3
Measurement methods: OSHA ID121, ID125G
Physical description: Dark, odorless particulate dispersed in air. [Note: Ferrovanadium metal is an alloy usually containing 50-80% vanadium.]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, resp sys; in animals: bron, pneu TO: Eyes, resp sys
First aid: Eye: Irr immed Breath: Resp support F','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9762c103a6da9d508f224af27b27940ed52837f3367558c8563c1ec45ee3d037',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0288-fibrous-glass-dust','Fibrous glass dust','September 2007, third printing','Publication 2005-149, PDF page 175',NULL,NULL,'Fibrous glass dust',NULL,'NIOSH 7400','Fiber glas®, Fiberglass, Glass fibers, Glass wool [Note: Usually produced from borosilicate & low alkali silicate glasses.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 175.
RTECS: LK3651000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 3 fibers/cm3 (fibers ≤ 3.5 μm in diameter & ≥ 10 μm in length) TWA 5 mg/m3 (total) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 7400
Physical description: Typically, glass filaments >3 μm in diameter or glass “wool” with diameters down to 0.05 μm & >1 μm in length.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, nose, throat; dysp TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Breath: Fresh air 145','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e4e7eeccdaf6deb72e83d8a9dfd1e75abd70c4140275edb6570fb9e964f228d3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0289-fluorine','Fluorine','September 2007, third printing','Publication 2005-149, PDF page 176',NULL,'7782-41-4','Fluorine',NULL,'None available','Fluorine-19','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 176.
Formula: F2
RTECS: LM6475000
IDLH: 25 ppm
Exposure limits: NIOSH REL: TWA 0.1 ppm (0.2 mg/m3) OSHA PEL: TWA 0.1 ppm (0.2 mg/m3)
Measurement methods: None available
Physical description: Pale-yellow to greenish gas with a pungent, irritating odor.
Incompatibilities and reactivities: Water, nitric acid, oxidizers, organic compounds [Note: Reacts violently with all combustible materials, except the metal containers in which it is shipped. Reacts with H2O to form hydrofluoric acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, nose, resp sys; lar spasm, wheez; pulm edema; eye, skin burns; in animals: liver, kidney damage TO: Eyes, skin, resp sys, liver, kidneys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e776065a0c35cf644066f4e1fad567173631f40da6c82c8be7b6d171505be685',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0290-fluorotrichloromethane','Fluorotrichloromethane','September 2007, third printing','Publication 2005-149, PDF page 176',NULL,'75-69-4','Fluorotrichloromethane',NULL,'NIOSH 1006','Freon® 11, Monofluorotrichloromethane, Refrigerant 11, Trichlorofluoromethane, Trichloromonofluoromethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 176.
Formula: CCl3F
RTECS: PB6125000
IDLH: 2000 ppm
Exposure limits: NIOSH REL: C 1000 ppm (5600 mg/m3) OSHA PEL†: TWA 1000 ppm (5600 mg/m3)
Measurement methods: NIOSH 1006
Physical description: Colorless to water-white, nearly odorless liquid or gas (above 75°F).
Incompatibilities and reactivities: Chemically-active metals such as sodium, potassium, calcium, powdered aluminum, zinc, magnesium & lithium shavings; granular barium
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Inco, tremor; derm; card arrhy, card arrest; asphy; liquid: frostbite TO: Skin, resp sys, CVS
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 146','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f61d206936b0f03eb9632185610691b3735c5b27622b767d8dab8a246b0824a1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0291-fluoroxene','Fluoroxene','September 2007, third printing','Publication 2005-149, PDF page 177',NULL,'406-90-6','Fluoroxene',NULL,'None available','2,2,2-Trifluoroethoxyethene; 2,2,2-Trifluoroethyl vinyl ether','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 177.
Formula: CF3CH2OCH=CH2
RTECS: KO4250000
IDLH: N.D.
Exposure limits: NIOSH REL*: C 2 ppm (10.3 mg/m3) [60-minute] [*Note: REL for exposure to waste anesthetic gas.] OSHA PEL: none
Measurement methods: None available
Physical description: Liquid. [inhalation anesthetic] [Note: A gas above 109°F.]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes; CNS depres, analgesia, anes, convuls, resp depres TO: Eyes, CNS
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed F','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7e0cf01f6db281bd733f9abfe2fdf231ab1c2524577205523d80d46487eb08a8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0292-fonofos','Fonofos','September 2007, third printing','Publication 2005-149, PDF page 177',NULL,'944-22-9','Fonofos',NULL,'NIOSH 5600 OSHA PV2027','Dyfonate®, Dyphonate, O-Ethyl-S-phenyl ethylphosphorothioate, Fonophos','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 177.
Formula: C10H15OPS2
RTECS: TA5950000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 [skin] OSHA PEL†: none
Measurement methods: NIOSH 5600 OSHA PV2027
Physical description: Light-yellow liquid with an aromatic odor. [insecticide]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Nau, vomit, abdom cramps, diarr, salv; head, dizz, lass; rhin, chest tight; blurred vision, miosis; card irreg; musc fasc; dysp TO: Resp sys, CNS, CVS, blood chol
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed 147','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ee603c4a6683d057a7787cedb4700f21205d84d2c1e8a7cbdd449797194c92e5',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0293-formaldehyde','Formaldehyde','September 2007, third printing','Publication 2005-149, PDF page 178',NULL,'50-00-0','Formaldehyde',NULL,'NIOSH 2016, 2541, 3500, 3800 OSHA ID205, 52','Methanal, Methyl aldehyde, Methylene oxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 178.
Formula: HCHO
RTECS: LP8925000
IDLH: Ca [20 ppm]
Exposure limits: NIOSH REL: Ca TWA 0.016 ppm C 0.1 ppm [15-minute] See Appendix A OSHA PEL: [1910.1048] TWA 0.75 ppm ST 2 ppm
Measurement methods: NIOSH 2016, 2541, 3500, 3800 OSHA ID205, 52
Physical description: Nearly colorless gas with a pungent, suffocating odor. [Note: Often used in an aqueous solution (see specific listing for Formalin).]
Incompatibilities and reactivities: Strong oxidizers, alkalis & acids; phenols; urea [Note: Pure formaldehyde has a tendency to polymerize. Reacts with HCl to form bis-Chloromethyl ether.]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, nose, throat, resp sys; lac; cough; wheez; [carc] TO: Eyes, resp sys [nasal cancer]
First aid: Eye: Irr immed Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f323c0bff17fc5cd024ee26c6dae2842183c7d3b8982fe9ab670db482ccda4c0',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0294-formalin-as-formaldehyde','Formalin (as formaldehyde)','September 2007, third printing','Publication 2005-149, PDF page 178',NULL,NULL,'Formalin (as formaldehyde)',NULL,'NIOSH 2016, 2541, 3500, 3800 OSHA ID205, 52','Formaldehyde solution [Note: Formalin is an aqueous solution that is 37% formaldehyde by weight; inhibited solutions usually contain 6-12% methyl alcohol. Also see specific listings for Formaldehyde and Methyl alcohol.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 178.
IDLH: Ca [20 ppm]
Exposure limits: NIOSH REL: Ca OSHA PEL: [1910.1048] TWA 0.75 ppm TWA 0.016 ppm ST 2 ppm C 0.1 ppm [15-minute] See Appendix A
Measurement methods: NIOSH 2016, 2541, 3500, 3800 OSHA ID205, 52
Physical description: Colorless liquid with a pungent odor.
Incompatibilities and reactivities: Strong oxidizers, alkalis & acids; phenols; urea; oxides; isocyanates; caustics; anhydrides
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose, throat, resp sys; lac; cough; wheez, derm; [carc] TO: Eyes, skin, resp sys [nasal cancer]
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed 148','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4727387db5773a8de1ac76c9340d2b2f1477b8d2b50b8a55709622bb1e0d78cd',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0295-formamide','Formamide','September 2007, third printing','Publication 2005-149, PDF page 179',NULL,'75-12-7','Formamide',NULL,'None available','Carbamaldehyde, Methanamide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 179.
Formula: HCONH2
RTECS: LQ0525000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 ppm (15 mg/m3) [skin] OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless, oily liquid. [Note: A solid below 37°F.]
Incompatibilities and reactivities: Oxidizers, iodine, pyridine, sulfur trioxide, copper, brass, lead [Note: Hygroscopic (i.e., absorbs moisture from the air).]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; drow, lass; nau; acidosis; skin eruptions; in animals: repro effects TO: Eyes, skin, resp sys, CNS, repro sys
First aid: Eye: Irr immed Skin: Water wash Breath: Resp support Swallow: Medical attention immed F','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','abfb915077ca63b072e16d44ea4cd9512130934ed6c4edcb9fa1719963d7a59b',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0296-formic-acid','Formic acid','September 2007, third printing','Publication 2005-149, PDF page 179',NULL,'64-18-6','Formic acid',NULL,'NIOSH 2011 OSHA ID186SG','Formic acid (85-95% in aqueous solution); Hydrogen carboxylic acid; Methanoic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 179.
Formula: HCOOH
RTECS: LQ4900000
IDLH: 30 ppm
Exposure limits: NIOSH REL: TWA 5 ppm (9 mg/m3) OSHA PEL: TWA 5 ppm (9 mg/m3)
Measurement methods: NIOSH 2011 OSHA ID186SG
Physical description: Colorless liquid with a pungent, penetrating odor. [Note: Often used in an aqueous solution.]
Incompatibilities and reactivities: Strong oxidizers, strong caustics, concentrated sulfuric acid [Note: Corrosive to metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes; skin, throat; skin burns, derm; lac; rhin; cough, dysp; nau TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 149','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b6141493719e153d448163d37c267e17272dfdbbb817db32153c1b72d1d20b74',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0297-furfural','Furfural','September 2007, third printing','Publication 2005-149, PDF page 180',NULL,'98-01-1','Furfural',NULL,'NIOSH 2529 OSHA 72','Fural, 2-Furancarboxaldehyde, Furfuraldehyde, 2-Furfuraldehyde','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 180.
Formula: C5H4O2
RTECS: LT7000000
IDLH: 100 ppm
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: TWA 5 ppm (20 mg/m3) [skin]
Measurement methods: NIOSH 2529 OSHA 72
Physical description: Colorless to amber liquid with an almond-like odor. [Note: Darkens in light and air.]
Incompatibilities and reactivities: Strong acids, oxidizers, strong alkalis [Note: May polymerize on contact with strong acids or strong alkalis.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, upper resp sys; head; derm TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','850a04659819ea3b278b12df6064dc727be925ebd862c2544a886800d894b210',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0298-furfuryl-alcohol','Furfuryl alcohol','September 2007, third printing','Publication 2005-149, PDF page 180',NULL,'98-00-0','Furfuryl alcohol',NULL,'NIOSH 2505','2-Furylmethanol, 2-Hydroxymethylfuran','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 180.
Formula: C5H6O2
RTECS: LU9100000
IDLH: 75 ppm
Exposure limits: NIOSH REL: TWA 10 ppm (40 mg/m3) [skin] ST 15 ppm (60 mg/m3) OSHA PEL†: TWA 50 ppm (200 mg/m3)
Measurement methods: NIOSH 2505
Physical description: Colorless to amber liquid with a faint, burning odor. [Note: Darkens on exposure to light.]
Incompatibilities and reactivities: Strong oxidizers & acids [Note: Contact with organic acids may lead to polymerization.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, muc memb; dizz; nau, diarr; diuresis; resp, body temperature depres; vomit; derm TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 150','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8f048e9fa1889cf80edecee5082a6cb19227504a947c4a97a0e0e49573269ea7',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0299-gasoline','Gasoline','September 2007, third printing','Publication 2005-149, PDF page 181',NULL,'8006-61-9','Gasoline',NULL,'OSHA PV2028','Motor fuel, Motor spirits, Natural gasoline, Petrol [Note: A complex mixture of volatile hydrocarbons (paraffins, cycloparaffins & aromatics).]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 181.
RTECS: LX3300000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL†: none
Measurement methods: OSHA PV2028
Physical description: Clear liquid with a characteristic odor.
Incompatibilities and reactivities: Strong oxidizers such as peroxides, nitric acid & perchlorates
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, muc memb; derm; head, lass, blurred vision, dizz, slurred speech, conf, convuls; chemical pneu (aspir liquid); possible liver, kidney damage; [carc] TO: Eyes, skin, resp sys, CNS, liver, kidneys [in animals: liver & kidney cancer]
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed G','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b2a2e6451d08f6224c8e9142179000b3559128abec369e5c5a05986599350143',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0300-germanium-tetrahydride','Germanium tetrahydride','September 2007, third printing','Publication 2005-149, PDF page 181',NULL,'7782-65-2','Germanium tetrahydride',NULL,'None available','Germane, Germanium hydride, Germanomethane, Monogermane [Note: Used chiefly for the production of high purity germanium for use in semiconductors.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 181.
Formula: GeH4
RTECS: LY4900000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.2 ppm (0.6 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless gas with a pungent odor. [Note: Shipped as a compressed gas.]
Incompatibilities and reactivities: Bromine
Exposure routes, symptoms, and target organs: ER: Inh SY: Mal, head, dizz, fainting; dysp; nau, vomit; kidney inj; hemolytic effects TO: CNS, kidneys, blood
First aid: Breath: Resp support 151','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e687b26ef1399ee8bef66f88fde1fd228d88a880de0104b0229363f1c2532627',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0301-glutaraldehyde','Glutaraldehyde','September 2007, third printing','Publication 2005-149, PDF page 182',NULL,'111-30-8','Glutaraldehyde',NULL,'NIOSH 2532 OSHA 64','Glutaric dialdehyde; 1,5-Pentanedial','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 182.
Formula: OCH(CH2)3CHO
RTECS: MA2450000
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.2 ppm (0.8 mg/m3) See Appendix C (Aldehydes) OSHA PEL†: none
Measurement methods: NIOSH 2532 OSHA 64
Physical description: Colorless liquid with a pungent odor.
Incompatibilities and reactivities: Strong oxidizers, strong bases [Note: Alkaline solutions of glutaraldehyde (i.e., activated glutaraldehyde) react with alcohol, ketones, amines, hydrazines & proteins.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; derm, sens skin; cough, asthma; nau, vomit TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d67ba349e715e23186d257f09828077fa7420caeda567aa01dd0fbd4976bc15a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0302-glycerin-mist','Glycerin (mist)','September 2007, third printing','Publication 2005-149, PDF page 182',NULL,'56-81-5','Glycerin (mist)',NULL,'NIOSH 0500, 0600','Glycerin (anhydrous); Glycerol; Glycyl alcohol; 1,2,3-Propanetriol; Trihydroxypropane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 182.
Formula: HOCH2CH(OH)CH2OH
RTECS: MA8050000
IDLH: N.D.
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: Clear, colorless, odorless, syrupy liquid or solid (below 64°F). [Note: The solid form melts above 64°F but the liquid form freezes at a much lower temperature.]
Incompatibilities and reactivities: Strong oxidizers (e.g., chromium trioxide, potassium chlorate, potassium permanganate) [Note: Hygroscopic (i.e., absorbs moisture from the air).]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, resp sys; head, nau, vomit; kidney inj TO: Eyes, skin, resp sys, kidneys
First aid: Eye: Irr immed Skin: Water wash Breath: Fresh air 152','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','eab5cd067f719bd52f25e470368e4f85826e48a28c1e95261e340e673447ef15',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0303-glycidol','Glycidol','September 2007, third printing','Publication 2005-149, PDF page 183',NULL,'556-52-5','Glycidol',NULL,'NIOSH 1608 OSHA 7','2,3-Epoxy-1-propanol; Epoxypropyl alcohol; Glycide; Hydroxymethyl ethylene oxide; 2-Hydroxymethyl oxiran; 3-Hydroxypropylene oxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 183.
Formula: C3H6O2
RTECS: UB4375000
IDLH: 150 ppm
Exposure limits: NIOSH REL: TWA 25 ppm (75 mg/m3) OSHA PEL†: TWA 50 ppm (150 mg/m3)
Measurement methods: NIOSH 1608 OSHA 7
Physical description: Colorless liquid.
Incompatibilities and reactivities: Strong oxidizers, nitrates
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water wash prompt Breath: Resp support Swallow: Medical attention immed G','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','afbe5cb6b4bdb41c37c9e4c822b697c17931c1108b2bddfd76566d07fdf5b9c1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0304-glycolonitrile','Glycolonitrile','September 2007, third printing','Publication 2005-149, PDF page 183',NULL,'107-16-4','Glycolonitrile',NULL,'None available','Cyanomethanol, Formaldehyde cyanohydrin, Glycolic nitrile, Glyconitrile, Hydroxyacetonitrile','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 183.
Formula: HOCH2CN
RTECS: AM0350000
IDLH: N.D.
Exposure limits: NIOSH REL: C 2 ppm (5 mg/m3) [15-minute] OSHA PEL: none
Measurement methods: None available
Physical description: Colorless, odorless, oily liquid. [Note: Forms cyanide in the body.]
Incompatibilities and reactivities: Traces of alkalis (promote violent polymerization)
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; head, dizz, lass, conf, convuls; dysp; abdom pain, nau, vomit TO: Eyes, skin, resp sys, CNS, CVS
First aid: Eye: Irr immed Skin: Water wash immed Breath: Resp support Swallow: Medical attention immed 153','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ff6af66907d09bd8a777df7a0902555ce48f3367d6bcfb825f61b56d77b00560',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0305-grain-dust-oat-wheat-barley','Grain dust (oat, wheat, barley)','September 2007, third printing','Publication 2005-149, PDF page 184',NULL,NULL,'Grain dust (oat, wheat, barley)',NULL,'NIOSH 0500','None [Note: Grain dust consists of 60-75% organic materials (cereal grains) & 25-40% inorganic materials (soil), and includes fertilizers, pesticides & microorganisms.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 184.
RTECS: MD7900000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 4 mg/m3 OSHA PEL: TWA 10 mg/m3
Measurement methods: NIOSH 0500
Physical description: Mixture of grain and all the other substances associated with its cultivation & harvesting.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, upper resp sys; cough, dysp, wheez, asthma, bron, chronic obstructive pulm disease; conj, derm, rhinitis, grain fever TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a3eeb2d4db818175f15c85489570fe02f4503a9dbad85795f70f1302c87be379',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0306-graphite-natural','Graphite (natural)','September 2007, third printing','Publication 2005-149, PDF page 184',NULL,'7782-42-5','Graphite (natural)',NULL,'NIOSH 0500, 0600','Black lead, Mineral carbon, Plumbago, Silver graphite, Stove black [Note: Also see specific listing for Graphite (synthetic).]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 184.
Formula: C
RTECS: MD9659600
IDLH: 1250 mg/m3
Exposure limits: NIOSH REL: TWA 2.5 mg/m3 (resp) OSHA PEL†: TWA 15 mppcf
Measurement methods: NIOSH 0500, 0600
Physical description: Steel gray to black, greasy feeling, odorless solid.
Incompatibilities and reactivities: Very strong oxidizers such as fluorine, chlorine trifluoride & potassium peroxide
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Cough, dysp, black sputum, decr pulm func, lung fib TO: Resp sys, CVS
First aid: Eye: Irr immed Breath: Fresh air 154','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2fb68ab0deecddd96bbdab7e8e1dffe0e5d64471eb4572785d2bb8c9edb34352',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0307-graphite-synthetic','Graphite (synthetic)','September 2007, third printing','Publication 2005-149, PDF page 185',NULL,'7440-44-0','Graphite (synthetic)',NULL,'NIOSH 0500, 0600','Acheson graphite, Artificial graphite [Note: Also see specific listing for Graphite (natural).]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 185.
Formula: C
RTECS: FF5250100
IDLH: N.D.
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: Steel gray to black, greasy feeling, odorless solid.
Incompatibilities and reactivities: Very strong oxidizers such as fluorine, chlorine trifluoride & potassium peroxide
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Cough, dysp, black sputum, decr pulm func, lung fib TO: Resp sys, CVS
First aid: Eye: Irr immed Breath: Fresh air G','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','1cdfc4a1b3b34b663ef362dfc5746bf0d67312aaed5daa2d80dc3f0e40dc12ad',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0308-gypsum','Gypsum','September 2007, third printing','Publication 2005-149, PDF page 185',NULL,'13397-24-5','Gypsum',NULL,'NIOSH 0500, 0600','Calcium(II) sulfate dihydrate, Gypsum stone, Hydrated calcium sulfate, Mineral white [Note: Gypsum is the dihydrate form of calcium sulfate; Plaster of Paris is the hemihydrate form.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 185.
Formula: CaSO4×2H2O
RTECS: MG2360000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: White or nearly white, odorless, crystalline solid.
Incompatibilities and reactivities: Aluminum (at high temperatures), diazomethane
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, muc memb, upper resp sys; cough, sneez, rhin TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Breath: Fresh air 155','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ee3f8f378cbfa5396c2fa39dbe0369abe31ec449293a41bca7baaefa16bcbce1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0309-hafnium','Hafnium','September 2007, third printing','Publication 2005-149, PDF page 186',NULL,'7440-58-6','Hafnium',NULL,'NIOSH S194 (II-5) OSHA ID121','Celtium, Elemental hafnium, Hafnium metal','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 186.
Formula: Hf
RTECS: MG4600000
IDLH: 50 mg/m3 (as Hf)
Exposure limits: NIOSH REL*: TWA 0.5 mg/m3 OSHA PEL*: TWA 0.5 mg/m3 [*Note: The REL and PEL also apply to other hafnium compounds (as Hf).]
Measurement methods: NIOSH S194 (II-5) OSHA ID121
Physical description: Highly lustrous, ductile, grayish solid.
Incompatibilities and reactivities: Strong oxidizers, chlorine
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: irrit eyes, skin, muc memb; liver damage TO: Eyes, skin, muc memb, liver
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ccd4dbef18819e0c6257082dc938184940db79391261fa915f074cfe0691d35c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0310-halothane','Halothane','September 2007, third printing','Publication 2005-149, PDF page 186',NULL,'151-67-7','Halothane',NULL,'OSHA 29','1-Bromo-1-chloro-2,2,2-trifluoroethane; 2-Bromo-2-chloro-1,1,1-trifluoroethane; 1,1,1-Trifluoro-2-bromo-2-chloroethane; 2,2,2-Trifluoro-1-bromo-1-chloroethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 186.
Formula: CF3CHBrCl
RTECS: KH6550000
IDLH: N.D.
Exposure limits: NIOSH REL*: C 2 ppm (16.2 mg/m3) [60-minute] [*Note: REL for exposure to waste anesthetic gas.] OSHA PEL: none
Measurement methods: OSHA 29
Physical description: Clear, colorless liquid with a sweetish, pleasant odor. [inhalation anesthetic]
Incompatibilities and reactivities: May attack rubber & some plastics; sensitive to light. [Note: Light causes decomposition. May be stabilized with 0.01% thymol.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; conf, drow, dizz, nau, analgesia, anes; card arrhy; liver, kidney damage; decr audio-visual performance; in animals: repro effects TO: Eyes, skin, resp sys, CVS, CNS, liver, kidneys, repro sys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed 156','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','16ee484b3d20b2e8aa32b9e34c7c1768173c9c6c28fea0d8c8c7c478516a454f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0311-heptachlor','Heptachlor','September 2007, third printing','Publication 2005-149, PDF page 187',NULL,'76-44-8','Heptachlor',NULL,'NIOSH S287 (II-5) OSHA PV2029','1,4,5,6,7,8,8-Heptachloro-3a,4,7,7a-tetrahydro-4,7-methanoindene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 187.
Formula: C10H5Cl7
RTECS: PC0700000
IDLH: Ca [35 mg/m3]
Exposure limits: NIOSH REL: Ca TWA 0.5 mg/m3 [skin] See Appendix A OSHA PEL: TWA 0.5 mg/m3 [skin]
Measurement methods: NIOSH S287 (II-5) OSHA PV2029
Physical description: White to light-tan crystals with a camphor-like odor. [insecticide]
Incompatibilities and reactivities: Iron, rust
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con
First aid: SY: In animals: tremor, convuls; liver damage; [carc] TO: CNS,liver [in animals: liver cancer] Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','18abbf596beb2f81206824333c651ab7d850f00378401d4f1a6092c9b01dc643',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0312-n-heptane','n-Heptane','September 2007, third printing','Publication 2005-149, PDF page 187',NULL,'142-82-5','n-Heptane',NULL,'NIOSH 1500','Heptane, normal-Heptane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 187.
Formula: CH3[CH2]5CH3
RTECS: MI7700000
IDLH: 750 ppm
Exposure limits: NIOSH REL: TWA 85 ppm (350 mg/m3) C 440 ppm (1800 mg/m3) [15-minute] OSHA PEL†: TWA 500 ppm (2000 mg/m3)
Measurement methods: NIOSH 1500
Physical description: Colorless liquid with a gasoline-like odor. OSHA 7
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Dizz, stupor, inco; loss of appetite, nau; derm; chemical pneu (aspir liquid); uncon TO: Skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5810c0fe577cda2feb5a8363b95f3ac27e0b35db8e3be48b8d8d62f8d3168638',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0313-1-heptanethiol','1-Heptanethiol','September 2007, third printing','Publication 2005-149, PDF page 188',NULL,'1639-09-4','1-Heptanethiol',NULL,'None available','Heptyl mercaptan, n-Heptyl mercaptan','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 188.
Formula: CH3[CH2]6SH
RTECS: MJ1400000
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.5 ppm (2.7 mg/m3) [15-minute] OSHA PEL: none
Measurement methods: None available
Physical description: Colorless liquid with a strong odor.
Incompatibilities and reactivities: Oxidizers, reducing agents, strong acids & bases, alkali metals
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; lass, cyan, incr respiration, nau, drow, head, vomit TO: Eyes, skin, resp sys, CNS, blood
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','486cf2b8f218a9d39b10657cdff922e14d6c1a66be8f608446366d5364743d38',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0314-hexachlorobutadiene','Hexachlorobutadiene','September 2007, third printing','Publication 2005-149, PDF page 188',NULL,'87-68-3','Hexachlorobutadiene',NULL,'NIOSH 2543','HCBD; Hexachloro-1,3-butadiene; 1,3-Hexachlorobutadiene; Perchlorobutadiene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 188.
Formula: Cl2C=CClCCl=CCl2
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca TWA 0.02 ppm (0.24 mg/m3) [skin] See Appendix A OSHA PEL†: none
Measurement methods: NIOSH 2543
Physical description: Clear, colorless liquid with a mild, turpentine-like odor.
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: In animals: irrit eyes, skin, resp sys; kidney damage; [carc] TO: Eyes, skin, resp sys, kidneys [in animals: kidney tumors]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 158','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2407d080bee1ae2921c07fdcb75cd30418d10955caf4f2dd994f030126b90fc5',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0315-hexachlorocyclopentadiene','Hexachlorocyclopentadiene','September 2007, third printing','Publication 2005-149, PDF page 189',NULL,'77-47-4','Hexachlorocyclopentadiene',NULL,'NIOSH 2518','HCCPD; Hexachloro-1,3-cyclopentadiene; 1,2,3,4,5,5-Hexachloro-1,3-cyclopentadiene; Perchlorocyclopentadiene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 189.
Formula: C5Cl6
RTECS: GY1225000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.01 ppm (0.1 mg/m3) OSHA PEL†: none
Measurement methods: NIOSH 2518
Physical description: Pale-yellow to amber-colored liquid with a pungent, unpleasant odor. [Note: A solid below 16°F.]
Incompatibilities and reactivities: Water, light [Note: Reacts slowly with water to form hydrochloric acid; will corrode iron & most metals in presence of moisture. Explosive hydrogen gas may collect in enclosed spaces in the presence of moisture.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; eye, skin burns; lac; sneez, cough, dysp, salv, pulm edema; nau, vomit, diarr; in animals: liver, kidney inj TO: Eyes, skin, resp sys, liver, kidneys
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed H','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','1780c1fe1cb18128d60f1b7fccbfc65f5ac2b3acfef14681d9775c68c92dede8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0316-hexachloroethane','Hexachloroethane','September 2007, third printing','Publication 2005-149, PDF page 189',NULL,'67-72-1','Hexachloroethane',NULL,'NIOSH 1003 OSHA 7','Carbon hexachloride, Ethane hexachloride, Perchloroethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 189.
Formula: Cl3CCCl3
RTECS: KI4025000
IDLH: Ca [300 ppm]
Exposure limits: NIOSH REL: Ca TWA 1 ppm (10 mg/m3) [skin] See Appendix A See Appendix C (Chloroethanes) OSHA PEL: TWA 1 ppm (10 mg/m3) [skin]
Measurement methods: NIOSH 1003 OSHA 7
Physical description: Colorless crystals with a camphor-like odor.
Incompatibilities and reactivities: Alkalis; metals such as zinc, cadmium, aluminum, hot iron & mercury
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, muc memb; in animals: kidney damage; [carc] TO: Eyes, skin, resp sys, kidneys [in animals: liver cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 159','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','dbada33d3c94e3e27481200358350d26f1f06a447320b78c114f94f94c02c937',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0317-hexachloronaphthalene','Hexachloronaphthalene','September 2007, third printing','Publication 2005-149, PDF page 190',NULL,'1335-87-1','Hexachloronaphthalene',NULL,'NIOSH S100 (II-2)','Halowax® 1014','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 190.
Formula: C10H2Cl6
RTECS: QJ7350000
IDLH: 2 mg/m3
Exposure limits: NIOSH REL: TWA 0.2 mg/m3 [skin] OSHA PEL: TWA 0.2 mg/m3 [skin]
Measurement methods: NIOSH S100 (II-2)
Physical description: White to light-yellow solid with an aromatic odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Acne-form derm, nau, conf, jaun, coma TO: Skin, liver
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','fa8124e27db4a113b48e416f7064cc91756f5435f3f1da5fc2ebc253ddde72da',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0318-1-hexadecanethiol','1-Hexadecanethiol','September 2007, third printing','Publication 2005-149, PDF page 190',NULL,'2917-26-2','1-Hexadecanethiol',NULL,'None available','Cetyl mercaptan, Hexadecanethiol-1, n-Hexadecanethiol, Hexadecyl mercaptan','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 190.
Formula: CH3[CH2]15SH
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.5 ppm (5.3 mg/m3) [15-minute] OSHA PEL: none
Measurement methods: None available
Physical description: Colorless liquid or solid (below 64-68°F) with a strong odor.
Incompatibilities and reactivities: Oxidizers, strong acids & bases, alkali metals, reducing agents
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; head, dizz, lass, cyan, nau, convuls TO: Eyes, skin, resp sys, CNS, blood
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 160','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a51b692fb1e7455a6a4417e96412e5dcee0626a8af1cb0c9b0fe4352ad90375c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0319-hexafluoroacetone','Hexafluoroacetone','September 2007, third printing','Publication 2005-149, PDF page 191',NULL,'684-16-2','Hexafluoroacetone',NULL,'None available','Hexafluoro-2-propanone; 1,1,1,3,3,3-Hexafluoro-2-propanone; HFA; Perfluoroacetone','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 191.
Formula: (CF3)2CO
RTECS: UC2450000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.1 ppm (0.7 mg/m3) [skin] OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless gas with a musty odor. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Water, acids [Note: Hygroscopic (i.e., absorbs moisture from the air); reacts with moisture to form a highly acidic sesquihydrate.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Con SY: Irrit eyes, skin, muc memb, resp sys; pulm edema; liquid: frostbite; in animals: terato, repro effects; kidney inj TO: Eyes, skin, resp sys, kidneys, repro sys
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support H','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','23196e32451af4cb9520cc000c2fc53a23f1346736438531c3f80c11bb1a5016',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0320-hexamethylene-diisocyanate','Hexamethylene diisocyanate','September 2007, third printing','Publication 2005-149, PDF page 191',NULL,'822-06-0','Hexamethylene diisocyanate',NULL,'NIOSH 5521, 5522, 5525 OSHA 42','1,6-Diisocyanatohexane; HDI; Hexamethylene-1,6-diisocyanate; 1,6-Hexamethylene diisocyanate; HMDI','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 191.
Formula: OCN[CH2]6NCO
RTECS: MO1740000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.005 ppm (0.035 mg/m3) C 0.020 ppm (0.140 mg/m3) [10-minute] OSHA PEL: none
Measurement methods: NIOSH 5521, 5522, 5525 OSHA 42
Physical description: Clear, colorless to slightly yellow liquid with a sharp, pungent odor.
Incompatibilities and reactivities: Water, alcohols, strong bases, amines, carboxylic acids, organotin catalysts [Note: Reacts slowly with water to form carbon dioxide. Avoid heating above 392°F (polymerizes).]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; cough, dysp, bron, wheez, pulm edema, asthma; corn damage, skin blisters TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed 161','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a93c156e6ae9c59f7cfd2fab2eaaa7ffd48eae7ff134e487b43d9b80e1a85402',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0321-hexamethyl-phosphoramide','Hexamethyl phosphoramide','September 2007, third printing','Publication 2005-149, PDF page 192',NULL,'680-31-9','Hexamethyl phosphoramide',NULL,'None available','Hexamethylphosphoric triamide, Hexamethylphosphorotriamide, HMPA, Tris(dimethylamino)phosphine oxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 192.
Formula: [(CH3)2N]3PO
RTECS: TD0875000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: none
Measurement methods: None available
Physical description: Clear, colorless liquid with an aromatic or mild, amine-like odor. [Note: A solid below 43°F.]
Incompatibilities and reactivities: Oxidizers, strong acids, chemically-active metals (e.g., potassium, sodium, magnesium, zinc)
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; dysp; abdom pain; [carc] TO: Eyes, skin, resp sys, CNS, GI tract [in animals: cancer of the nasal cavity]
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4a6edf5b450a7e9d446315706631b1888d806d808e566358045bc75446d6ffd9',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0322-n-hexane','n-Hexane','September 2007, third printing','Publication 2005-149, PDF page 192',NULL,'110-54-3','n-Hexane',NULL,'NIOSH 1500, 3800 OSHA 7','Hexane, Hexyl hydride, normal-Hexane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 192.
Formula: CH3[CH2]4CH3
RTECS: MN9275000
IDLH: 1100 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 50 ppm (180 mg/m3) OSHA PEL†: TWA 500 ppm (1800 mg/m3)
Measurement methods: NIOSH 1500, 3800 OSHA 7
Physical description: Colorless liquid with a gasoline-like odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose; nau, head; peri neur: numb extremities, musc weak; derm; dizz; chemical pneu (aspir liquid) TO: Eyes, skin, resp sys, CNS, PNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 162','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b1da2151adc298173f069eee878872b97b13fd7e56942598f0306312169659c3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0323-hexane-isomers-excluding-n-hexane','Hexane isomers (excluding n-Hexane)','September 2007, third printing','Publication 2005-149, PDF page 193',NULL,NULL,'Hexane isomers (excluding n-Hexane)',NULL,'None available','Diethylmethylmethane; Diisopropyl; 2,2-Dimethylbutane; 2,3-Dimethylbutane; Isohexane; 2-Methylpentane; 3-Methylpentane [Note: Also see specific listing for n-Hexane.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 193.
Formula: C6H14
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 100 ppm (350 mg/m3) C 510 ppm (1800 mg/m3) [15-minute] OSHA PEL†: none
Measurement methods: None available
Physical description: Clear liquids with mild, gasoline-like odors. [Note: Includes all the isomers of hexane except n-hexane.]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; head, dizz; nau; chemical pneu (aspir liquid); derm TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed H','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','906b849d052880a8988e44c7758a0536bef2bee4b62554240a0d7c0edd1030ca',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0324-n-hexanethiol','n-Hexanethiol','September 2007, third printing','Publication 2005-149, PDF page 193',NULL,'111-31-9','n-Hexanethiol',NULL,'None available','1-Hexanethiol, Hexyl mercaptan, n-Hexyl mercaptan, n-Hexylthiol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 193.
Formula: CH3[CH2]5SH
RTECS: MO4550000
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.5 ppm (2.7 mg/m3) [15-minute] OSHA PEL: none
Measurement methods: None available
Physical description: Colorless liquid with an unpleasant odor.
Incompatibilities and reactivities: Oxidizers, reducing agents, strong acids & bases, alkali metals
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; lass, cyan, incr respiration, nau, drow, head, vomit TO: Eyes, skin, resp sys, CNS, blood
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 163','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','66d3dfafd0bf2d354586660abfbfd2362f44f7dbfad1391a27f2a0afa3b68da9',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0325-2-hexanone','2-Hexanone','September 2007, third printing','Publication 2005-149, PDF page 194',NULL,'591-78-6','2-Hexanone',NULL,'NIOSH 1300, 2555 OSHA PV2031','Butyl methyl ketone, MBK, Methyl butyl ketone, Methyl n-butyl ketone','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 194.
Formula: CH3CO[CH2]3CH3
RTECS: MP1400000
IDLH: 1600 ppm
Exposure limits: NIOSH REL: TWA 1 ppm (4 mg/m3) OSHA PEL†: TWA 100 ppm (410 mg/m3)
Measurement methods: NIOSH 1300, 2555 OSHA PV2031
Physical description: Colorless liquid with an acetone-like odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose; peri neur: lass, pares; derm; head, drow TO: Eyes, skin, resp sys, CNS, PNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','54afb66a0bc3e38e79730a46cb6165c5511483ec68c7399a52d4af9a46932cbd',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0326-hexone','Hexone','September 2007, third printing','Publication 2005-149, PDF page 194',NULL,'108-10-1','Hexone',NULL,'NIOSH 1300, 2555 OSHA 1004','Isobutyl methyl ketone, Methyl isobutyl ketone, 4-Methyl 2-pentanone, MIBK','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 194.
Formula: CH3COCH2CH(CH3)2
RTECS: SA9275000
IDLH: 500 ppm
Exposure limits: NIOSH REL: TWA 50 ppm (205 mg/m3) ST 75 ppm (300 mg/m3) OSHA PEL†: TWA 100 ppm (410 mg/m3)
Measurement methods: NIOSH 1300, 2555 OSHA 1004
Physical description: Colorless liquid with a pleasant odor.
Incompatibilities and reactivities: Strong oxidizers, potassium tert-butoxide
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; head, narco, coma; derm; in animals: liver, kidney damage TO: Eyes, skin, resp sys, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed 164','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bf5da983fc5cb3be73f2cdea98774dcd64364b53cde0130e8a615ed32820d719',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0327-sec-hexyl-acetate','sec-Hexyl acetate','September 2007, third printing','Publication 2005-149, PDF page 195',NULL,'108-84-9','sec-Hexyl acetate',NULL,'NIOSH 1450 OSHA 7','1,3-Dimethylbutyl acetate; Methylisoamyl acetate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 195.
Formula: C8H16O2
RTECS: SA7525000
IDLH: 500 ppm
Exposure limits: NIOSH REL: TWA 50 ppm (300 mg/m3) OSHA PEL: TWA 50 ppm (300 mg/m3)
Measurement methods: NIOSH 1450 OSHA 7
Physical description: Colorless liquid with a mild, pleasant, fruity odor.
Incompatibilities and reactivities: Nitrates; strong oxidizers, alkalis & acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; head; in animals: narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed H','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3da53e602158617aa418116600f69db64b7b7f5c09ccd97de4c9c6d3d634411f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0328-hexylene-glycol','Hexylene glycol','September 2007, third printing','Publication 2005-149, PDF page 195',NULL,'107-41-5','Hexylene glycol',NULL,'OSHA PV2101','2,4-Dihydroxy-2-methylpentane; 2-Methyl-2,4-pentanediol; 4-Methyl-2,4-pentanediol; 2-Methylpentane-2,4-diol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 195.
Formula: (CH3)2COHCH2CHOHCH3
RTECS: SA0810000
IDLH: N.D.
Exposure limits: NIOSH REL: C 25 ppm (125 mg/m3) OSHA PEL†: none
Measurement methods: OSHA PV2101
Physical description: Colorless liquid with a mild, sweetish odor.
Incompatibilities and reactivities: Strong oxidizers, strong acids [Note: Hygroscopic (i.e., absorbs moisture from the air).]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; head, dizz, nau, inco, CNS depres; derm, skin sens TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water wash immed Breath: Resp support Swallow: Medical attention immed 165','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','957d2e9a26f9fe06cb4a696f90b568c832b0638ecd3c9b8b28f231ea3cb24af0',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0329-hydrazine','Hydrazine','September 2007, third printing','Publication 2005-149, PDF page 196',NULL,'302-01-2','Hydrazine',NULL,'NIOSH 3503 OSHA 20, 108','Diamine, Hydrazine (anhydrous), Hydrazine base','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 196.
Formula: H2NNH2
RTECS: MU7175000
IDLH: Ca [50 ppm]
Exposure limits: NIOSH REL: Ca C 0.03 ppm (0.04 mg/m3) [2-hour] See Appendix A OSHA PEL†: TWA 1 ppm (1.3 mg/m3) [skin]
Measurement methods: NIOSH 3503 OSHA 20, 108
Physical description: Colorless, fuming, oily liquid with an ammonia-like odor. [Note: A solid below 36°F.]
Incompatibilities and reactivities: Oxidizers, hydrogen peroxide, nitric acid, metallic oxides, acids [Note: Can ignite SPONTANEOUSLY on contact with oxidizers or porous materials such as earth, wood & cloth.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; temporary blindness; dizz, nau; derm; eye, skin burns; in animals: bron, pulm edema; liver, kidney damage; convuls; [carc] TO: Eyes, skin, resp sys, CNS, liver, kidneys [in animals: tumors of the lungs, liver, blood vessels & intestine]
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','49cfb8bccc4904d91c53602683964dd844c562cc0a9fe332716368dcd25da021',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0330-hydrogenated-terphenyls','Hydrogenated terphenyls','September 2007, third printing','Publication 2005-149, PDF page 196',NULL,'61788-32-7','Hydrogenated terphenyls',NULL,'None available','Hydrogenated diphenylbenzenes, Hydrogenated phenylbiphenyls, Hydrogenated triphenyls [Note: Complex mixture of terphenyl isomers that are partially hydrogenated.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 196.
Formula: (C6Hn)3
RTECS: WZ6535000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.5 ppm (5 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Clear, oily, pale-yellow liquids with a faint odor. [plasticizer/heat-transfer media]
Incompatibilities and reactivities: None reported [Note: When heated, irritating vapors will be released.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; liver, kidney, hemato damage TO: Eyes, skin, resp sys, liver, kidneys, hemato sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 166','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a4fe401da65d11a88cc4a3e87a3f40dc2335bbd229f7ebcb4e1a7da662b27ce3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0331-hydrogen-bromide','Hydrogen bromide','September 2007, third printing','Publication 2005-149, PDF page 197',NULL,'10035-10-6','Hydrogen bromide',NULL,'NIOSH 7903 OSHA ID165SG','Anhydrous hydrogen bromide; Aqueous hydrogen bromide (i.e., Hydrobromic acid)','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 197.
Formula: HBr
RTECS: MW3850000
IDLH: 30 ppm
Exposure limits: NIOSH REL: C 3 ppm (10 mg/m3) OSHA PEL†: TWA 3 ppm (10 mg/m3)
Measurement methods: NIOSH 7903 OSHA ID165SG
Physical description: Colorless gas with a sharp, irritating odor. [Note: Shipped as a liquefied compressed gas. Often used in an aqueous solution.]
Incompatibilities and reactivities: Strong oxidizers, strong caustics, moisture, copper, brass, zinc [Note: Hydrobromic acid is highly corrosive to most metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing (solution), Con SY: Irrit eyes, skin, nose, throat; solution: eye, skin burns; liquid: frostbite TO: Eyes, skin, resp sys
First aid: Eye: Irr immed (solution)/Frostbite Skin: Water flush immed (solution)/Frostbite Breath: Resp support Swallow: Medical attention immed (solution) H','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','dd8808612427f705a40c11ac6022645cfdf7240a111e2a30ead90eb134c42fc4',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0332-hydrogen-chloride','Hydrogen chloride','September 2007, third printing','Publication 2005-149, PDF page 197',NULL,'7647-01-0','Hydrogen chloride',NULL,'NIOSH 7903 OSHA ID174SG','Anhydrous hydrogen chloride; Aqueous hydrogen chloride (i.e., Hydrochloric acid, Muriatic acid) [Note: Often used in an aqueous solution.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 197.
Formula: HCl
RTECS: MW4025000
IDLH: 50 ppm
Exposure limits: NIOSH REL: C 5 ppm (7 mg/m3) OSHA PEL: C 5 ppm (7 mg/m3)
Measurement methods: NIOSH 7903 OSHA ID174SG
Physical description: Colorless to slightly yellow gas with a pungent, irritating odor. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Hydroxides, amines, alkalis, copper, brass, zinc [Note: Hydrochloric acid is highly corrosive to most metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing (solution), Con SY: Irrit nose, throat, larynx; cough, choking; derm; solution: eye, skin burns; liquid: frostbite; in animals: lar spasm; pulm edema TO: Eyes, skin, resp sys
First aid: Eye: Irr immed (solution)/Frostbite Skin: Water flush immed (solution)/Frostbite Breath: Resp support Swallow: Medical attention immed (solution) 167','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','50b05a53c68e7bee97936baadaa45acd0f803800204e4db1934e8c2fce8a1280',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0333-hydrogen-cyanide','Hydrogen cyanide','September 2007, third printing','Publication 2005-149, PDF page 198',NULL,'74-90-8','Hydrogen cyanide',NULL,'NIOSH 6010, 6017','Formonitrile, Hydrocyanic acid, Prussic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 198.
Formula: HCN
RTECS: MW6825000
IDLH: 50 ppm
Exposure limits: NIOSH REL: ST 4.7 ppm (5 mg/m3) [skin] OSHA PEL†: TWA 10 ppm (11 mg/m3) [skin]
Measurement methods: NIOSH 6010, 6017
Physical description: Colorless or pale-blue liquid or gas (above 78°F) with a bitter, almond-like odor. [Note: Often used as a 96% solution in water.]
Incompatibilities and reactivities: Amines, oxidizers, acids, sodium hydroxide, calcium hydroxide, sodium carbonate, caustics, ammonia [Note: Can polymerize at 122-140°F.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Asphy; lass, head, conf; nau, vomit; incr rate and depth of respiration or respiration slow and gasping; thyroid, blood changes TO: CNS, CVS, thyroid, blood
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d94aa5ac309d4b9481a2e3c185682a290695bae8031422e6db63477f8ce75f9d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0334-hydrogen-fluoride','Hydrogen fluoride','September 2007, third printing','Publication 2005-149, PDF page 198',NULL,'7664-39-3','Hydrogen fluoride',NULL,'NIOSH 3800, 7902, 7903, 7906 OSHA ID110','Anhydrous hydrogen fluoride; Aqueous hydrogen fluoride (i.e., Hydrofluoric acid); HF-A','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 198.
Formula: HF
RTECS: MW7875000
IDLH: 30 ppm
Exposure limits: NIOSH REL: TWA 3 ppm (2.5 mg/m3) C 6 ppm (5 mg/m3) [15-minute] OSHA PEL†: TWA 3 ppm
Measurement methods: NIOSH 3800, 7902, 7903, 7906 OSHA ID110
Physical description: Colorless gas or fuming liquid (below 67°F) with a strong, irritating odor. [Note: Shipped in cylinders.]
Incompatibilities and reactivities: Metals, water or steam [Note: Corrosive to metals. Will attack glass and concrete.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs (liquid), Ing (solution), Con SY: Irrit eyes, skin, nose, throat; pulm edema; eye, skin burns; rhinitis; bron; bone changes TO: Eyes, skin, resp sys, bones
First aid: Eye: Irr immed (solution/liquid) Skin: Water flush immed (solution/liquid) Breath: Resp support Swallow: Medical attention immed (solution) 168','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7e1724e8cf608aa3c30ed34c556c61d811a5d9d0747d5a04ab6d8d51f302dc33',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0335-hydrogen-peroxide','Hydrogen peroxide','September 2007, third printing','Publication 2005-149, PDF page 199',NULL,'7722-84-1','Hydrogen peroxide',NULL,'OSHA ID126SG','High-strength hydrogen peroxide, Hydrogen dioxide, Hydrogen peroxide (aqueous), Hydroperoxide, Peroxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 199.
Formula: H2O2
RTECS: MX0900000
IDLH: 75 ppm
Exposure limits: NIOSH REL: TWA 1 ppm (1.4 mg/m3) OSHA PEL: TWA 1 ppm (1.4 mg/m3)
Measurement methods: OSHA ID126SG
Physical description: Colorless liquid with a slightly sharp odor. [Note: The pure compound is a crystalline solid below 12°F. Often used in an aqueous solution.]
Incompatibilities and reactivities: Oxidizable materials, iron, copper, brass, bronze, chromium, zinc, lead, silver, manganese [Note: Contact with combustible material may result in SPONTANEOUS combustion.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose, throat; corn ulcer; eryt, vesic skin; bleaching hair TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed H','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e528b3ea1d9d1b0b2acfe423606fe5b5d17ad2a0cceb1c50f9babb138e130dfa',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0336-hydrogen-selenide','Hydrogen selenide','September 2007, third printing','Publication 2005-149, PDF page 199',NULL,'7783-07-5','Hydrogen selenide',NULL,'None available','Selenium dihydride, Selenium hydride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 199.
Formula: H2Se
RTECS: MX1050000
IDLH: 1 ppm
Exposure limits: NIOSH REL: TWA 0.05 ppm (0.2 mg/m3) OSHA PEL: TWA 0.05 ppm (0.2 mg/m3)
Measurement methods: None available
Physical description: Colorless gas with an odor resembling decayed horseradish. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Strong oxidizers, acids, water, halogenated hydrocarbons
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, nose, throat; nau, vomit, diarr; metallic taste, garlic breath; dizz, lass; liquid: frostbite; in animals: pneu; liver damage TO: Eyes, resp sys, liver
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support 169','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8e083e184fc0db7eab27352ddfa4a00e36472e2026b8d588bfaa3f399e5783b1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0337-hydrogen-sulfide','Hydrogen sulfide','September 2007, third printing','Publication 2005-149, PDF page 200',NULL,'7783-06-4','Hydrogen sulfide',NULL,'NIOSH 6013 OSHA ID141','Hydrosulfuric acid, Sewer gas, Sulfuretted hydrogen','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 200.
Formula: H2S
RTECS: MX1225000
IDLH: 100 ppm
Exposure limits: NIOSH REL: C 10 ppm (15 mg/m3) [10-minute] OSHA PEL†: C 20 ppm 50 ppm [10-minute maximum peak]
Measurement methods: NIOSH 6013 OSHA ID141
Physical description: Colorless gas with a strong odor of rotten eggs. [Note: Sense of smell becomes rapidly fatigued & can NOT be relied upon to warn of the continuous presence of H2S. Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Strong oxidizers, strong nitric acid, metals
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, resp sys; apnea, coma, convuls; conj, eye pain, lac, photo, corn vesic; dizz, head, lass, irrity, insom; GI dist; liquid: frostbite TO: Eyes, resp sys, CNS
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c89533daa37163731e7b205f896fbf00607bbea375b8ae5c663b08667bbb172c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0338-hydroquinone','Hydroquinone','September 2007, third printing','Publication 2005-149, PDF page 200',NULL,'123-31-9','Hydroquinone',NULL,'NIOSH 5004 OSHA PV2094','p-Benzenediol; 1,4-Benzenediol; Dihydroxybenzene; 1,4-Dihydroxybenzene; Quinol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 200.
Formula: C6H4(OH)2
RTECS: MX3500000
IDLH: 50 mg/m3
Exposure limits: NIOSH REL: C 2 mg/m3 [15-minute] OSHA PEL: TWA 2 mg/m3
Measurement methods: NIOSH 5004 OSHA PV2094
Physical description: Light-tan, light-gray, or colorless crystals.
Incompatibilities and reactivities: Strong oxidizers, alkalis
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes; conj; kera; CNS excitement; colored urine, nau, dizz, suffocation, rapid breath; musc twitch, delirium; collapse; skin irrit, sens, derm TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush Breath: Resp support Swallow: Medical attention immed 170','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8b4f9f83cd11efa818c05f45acd89b0060576b728063fddfe37190c7db7024cf',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0339-2-hydroxypropyl-acrylate','2-Hydroxypropyl acrylate','September 2007, third printing','Publication 2005-149, PDF page 201',NULL,'999-61-1','2-Hydroxypropyl acrylate',NULL,'None available','HPA, β-Hydroxypropyl acrylate, Propylene glycol monoacrylate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 201.
Formula: CH2=CHCOOCH2CHOHCH3
RTECS: AT1925000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.5 ppm (3 mg/m3) [skin] OSHA PEL†: none
Measurement methods: None available
Physical description: Clear to light-yellow liquid wiith a sweetish, solvent odor.
Incompatibilities and reactivities: Water [Note: Can become unstable at high temperatures & pressures or may react with water with some release of energy, but not violently.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; eye, skin burns; cough, dysp TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed I','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5600d243817a2947bb1e3bc77aeef10f310869360c27a2802055afe2449ef8eb',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0340-indene','Indene','September 2007, third printing','Publication 2005-149, PDF page 201',NULL,'95-13-6','Indene',NULL,'None available','Indonaphthene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 201.
Formula: C9H8
RTECS: NK8225000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 ppm (45 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless liquid. [Note: A solid below 29°F.]
Incompatibilities and reactivities: None reported [Note: Polymerizes & oxidizes on standing. It has exploded during nitration with (H2SO4 + HNO3).]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: irrit eyes, skin, muc memb; derm, skin sens; chemical pneu (aspir liquid); liver, kidney, spleen inj TO: Eyes, skin, resp sys, liver, kidneys, spleen
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed 171','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ce0ff6598c0148ad051ba9d2389fbbc4972f4ea9d7ffdadc0633d8ee467f683e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0341-indium','Indium','September 2007, third printing','Publication 2005-149, PDF page 202',NULL,'7440-74-6','Indium',NULL,'NIOSH 7303, P&CAM173 (II-5) OSHA ID121','Indium metal','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 202.
Formula: In
RTECS: NL1050000
IDLH: N.D.
Exposure limits: NIOSH REL*: TWA 0.1 mg/m3 [*Note: The REL also applies to other indium compounds (as In).] OSHA PEL†: none
Measurement methods: NIOSH 7303, P&CAM173 (II-5) OSHA ID121
Physical description: Ductile, shiny, silver-white metal that is softer than lead.
Incompatibilities and reactivities: (Dinitrogen tetraoxide + acetonitrile), mercury(II) bromide (at 662°F), sulfur (mixtures ignite when heated) [Note: oxidizes readily at higher temperatures.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; possible liver, kidney, heart, blood effects; pulm edema TO: Eyes, skin, resp sys, liver, kidneys, heart, blood
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a82e004bdf28af1542764a2393462bd5fabc19472ee31c9069806e79f4169759',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0342-iodine','Iodine','September 2007, third printing','Publication 2005-149, PDF page 202',NULL,'7553-56-2','Iodine',NULL,'NIOSH 6005 OSHA ID212','Iodine crystals, Molecular iodine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 202.
Formula: I2
RTECS: NN1575000
IDLH: 2 ppm
Exposure limits: NIOSH REL: C 0.1 ppm (1 mg/m3) OSHA PEL: C 0.1 ppm (1 mg/m3)
Measurement methods: NIOSH 6005 OSHA ID212
Physical description: Violet solid with a sharp, characteristic odor.
Incompatibilities and reactivities: Ammonia, acetylene, acetaldehyde, powdered aluminum, active metals, liquid chlorine
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose; lac; head; chest tight; skin burns, rash; cutaneous hypersensitivity TO: Eyes, skin, resp sys, CNS, CVS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 172','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e2b0559cbd63f2f05f10062c279de1e47e2089f11c8a825a802c63b1b22ef487',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0343-iodoform','Iodoform','September 2007, third printing','Publication 2005-149, PDF page 203',NULL,'75-47-8','Iodoform',NULL,'None available','Triiodomethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 203.
Formula: CHI3
RTECS: PB7000000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.6 ppm (10 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Yellow to greenish-yellow powder or crystalline solid with a pungent, disagreeable odor. [antiseptic for external use]
Incompatibilities and reactivities: Strong oxidizers, lithium, metallic salts (e.g., mercuric oxide, silver nitrate), strong bases, calomel, tannin
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; lass, dizz, nau, inco, CNS depres; dysp; liver, kidney, heart damage; vis dist TO: Eyes, skin, resp sys, liver, kidneys, heart
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed I','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e8fa5d81f666224a70074ccdfe93038f142c40d92ecde33518b1a834581c41dc',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0344-iron-oxide-dust-and-fume-as-fe','Iron oxide dust and fume (as Fe)','September 2007, third printing','Publication 2005-149, PDF page 203',NULL,'1309-37-1','Iron oxide dust and fume (as Fe)',NULL,'NIOSH 7300, 7301, 7303, 9102 OSHA ID121, ID125G','Ferric oxide, Iron(III) oxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 203.
Formula: Fe2O3
RTECS: NO7400000; NO7525000
IDLH: 2500 mg/m3 (as Fe)
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL: TWA 10 mg/m3
Measurement methods: NIOSH 7300, 7301, 7303, 9102 OSHA ID121, ID125G
Physical description: Reddish-brown solid. [Note: Exposure to fume may occur during the arc-welding of iron.]
Incompatibilities and reactivities: Calcium hypochlorite
Exposure routes, symptoms, and target organs: ER: Inh SY: Benign pneumoconiosis with X-ray shadows indistinguishable from fibrotic pneumoconiosis (siderosis) TO: Resp sys
First aid: Breath: Resp support 173','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3f53761b40745d03a0fef7c9fd2648f7ffdb0d7ea79231bfe4548eefb93ce726',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0345-iron-pentacarbonyl-as-fe','Iron pentacarbonyl (as Fe)','September 2007, third printing','Publication 2005-149, PDF page 204',NULL,'13463-40-6','Iron pentacarbonyl (as Fe)',NULL,'None available','Iron carbonyl, Pentacarbonyl iron','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 204.
Formula: Fe(CO)5
RTECS: NO4900000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.1 ppm (0.23 mg/m3) ST 0.2 ppm (0.45 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless to yellow to dark-red, oily liquid.
Incompatibilities and reactivities: Oxidizers, nitrogen oxide, (zinc + cobalt halides) [Note: Pyrophoric (i.e., ignites spontaneously in air). Decomposed by light or air, releasing carbon monoxide.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, muc memb, resp sys; head, dizz, nau, vomit; fever, cyan, cough, dysp; liver, kidney, lung inj; degenerative changes in CNS TO: Eyes, resp sys, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','fde048fe20128fa856bf0b1ea3068b4dd3a35a6674e1c9aee553617b1ad9ebaa',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0346-iron-salts-soluble-as-fe','Iron salts (soluble, as Fe)','September 2007, third printing','Publication 2005-149, PDF page 204',NULL,NULL,'Iron salts (soluble, as Fe)',NULL,'NIOSH 7300, 7301, 7303, 9102 OSHA ID121, ID125G','FeSO4: Ferrous sulfate, Iron(II) sulfate; FeCl2: Ferrous chloride, Iron(II) chloride; Fe(NO3)3: Ferric nitrate, Iron(III) nitrate; Fe(SO4)3: Ferric sulfate, Iron(III) sulfate; FeCl3: Ferric chloride, Iron (III) chloride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 204.
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 7300, 7301, 7303, 9102 OSHA ID121, ID125G
Physical description: Appearance and odor vary depending upon the specific soluble iron salt.
Incompatibilities and reactivities: Varies
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; abdom pain, diarr, vomit; possible liver damage TO: Eyes, skin, resp sys, liver, GI tract
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed 174','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','1e18110e319c8b93754de7b48365ada8f4206f1a93cbd9c3a25b3a065d713135',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0347-isoamyl-acetate','Isoamyl acetate','September 2007, third printing','Publication 2005-149, PDF page 205',NULL,'123-92-2','Isoamyl acetate',NULL,'NIOSH 1450 OSHA 7','Banana oil, Isopentyl acetate, 3-Methyl-1-butanol acetate, 3-Methylbutyl ester of acetic acid, 3-Methylbutyl ethanoate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 205.
Formula: CH3COOCH2CH2CH(CH3)2
RTECS: NS9800000
IDLH: 1000 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (525 mg/m3) OSHA PEL: TWA 100 ppm (525 mg/m3)
Measurement methods: NIOSH 1450 OSHA 7
Physical description: Colorless liquid with a banana-like odor.
Incompatibilities and reactivities: Nitrates; strong oxidizers, alkalis & acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; derm; in animals: narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed I','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','974bf4c7a2e8bab6742a1991ceb3bf33f517cfeef7cf03389bb2a263095f5a73',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0348-isoamyl-alcohol-primary','Isoamyl alcohol (primary)','September 2007, third printing','Publication 2005-149, PDF page 205',NULL,'123-51-3','Isoamyl alcohol (primary)',NULL,'NIOSH 1402, 1405','Fermentation amyl alcohol, Fusel oil, Isobutyl carbinol, Isopentyl alcohol, 3-Methyl-1-butanol, Primary isoamyl alcohol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 205.
Formula: (CH3)2CHCH2CH2OH
RTECS: EL5425000
IDLH: 500 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (360 mg/m3) ST 125 ppm (450 mg/m3) OSHA PEL†: TWA 100 ppm (360 mg/m3)
Measurement methods: NIOSH 1402, 1405
Physical description: Colorless liquid with a disagreeable odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; head, dizz; cough, dysp, nau, vomit, diarr; skin cracking; in animals: narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed 175','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','50f92459353e6b8007543fe6af5e4da60108e6d2c3cf58e34dd3b299c7fa61ff',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0349-isoamyl-alcohol-secondary','Isoamyl alcohol (secondary)','September 2007, third printing','Publication 2005-149, PDF page 206',NULL,'6032-29-7','Isoamyl alcohol (secondary)',NULL,NULL,'3-Methyl-2-butanol, Secondary isoamyl alcohol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 206.
Formula: (CH3)2CHCH(OH)CH3
RTECS: SA4900000
IDLH: 500 ppm
Exposure limits: 176 I NIOSH REL: TWA 100 ppm (360 mg/m3) ST 125 ppm (450 mg/m3) OSHA PEL†: TWA 100 ppm (360 mg/m3)
Physical description: Colorless liquid with a disagreeable odor. NIOSH 1402
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; head, dizz; cough, dysp, nau, vomit, diarr; skin cracking; in animals: narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e09928f85e997a66994f4ee2277290728b171eca3c39c27c1fb55cf48819fbf0',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0350-isobutane','Isobutane','September 2007, third printing','Publication 2005-149, PDF page 206',NULL,'75-28-5','Isobutane',NULL,'None available','2-Methylpropane [Note: Also see specific listing for n-Butane.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 206.
Formula: CH3CH(CH3)2
RTECS: TZ4300000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 800 ppm (1900 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless gas with a gasoline-like or natural gas odor. [Note: Shipped as a liquefied compressed gas. A liquid below 11°F.]
Incompatibilities and reactivities: Strong oxidizers (e.g., nitrates & perchlorates), chlorine, fluorine, (nickel carbonyl + oxygen)
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Drow, narco, asphy; liquid: frostbite TO: CNS
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','16ba1bddabb965e7d144ed9dccbfdecb4a87ed42283c6a23e461261fb5090da1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0351-isobutyl-acetate','Isobutyl acetate','September 2007, third printing','Publication 2005-149, PDF page 207',NULL,'110-19-0','Isobutyl acetate',NULL,'NIOSH 1450 OSHA 7','Isobutyl ester of acetic acid, 2-Methylpropyl acetate, 2-Methylpropyl ester of acetic acid, β-Methylpropyl ethanoate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 207.
Formula: CH3COOCH2CH(CH3)2
RTECS: AI4025000
IDLH: 1300 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 150 ppm (700 mg/m3) OSHA PEL: TWA 150 ppm (700 mg/m3)
Measurement methods: NIOSH 1450 OSHA 7
Physical description: Colorless liquid with a fruity, floral odor.
Incompatibilities and reactivities: Nitrates; strong oxidizers, alkalis & acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; head, drow, anes; in animals: narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed I','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ec7da1384092f6d2a3144dc20ef0586dc47e23cb67b2df532e8b2945f52c020f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0352-isobutyl-alcohol','Isobutyl alcohol','September 2007, third printing','Publication 2005-149, PDF page 207',NULL,'78-83-1','Isobutyl alcohol',NULL,'NIOSH 1401, 1405 OSHA 7','IBA, Isobutanol, Isopropylcarbinol, 2-Methyl-1-propanol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 207.
Formula: (CH3)2CHCH2OH
RTECS: NP9625000
IDLH: 1600 ppm
Exposure limits: NIOSH REL: TWA 50 ppm (150 mg/m3) OSHA PEL†: TWA 100 ppm (300 mg/m3)
Measurement methods: NIOSH 1401, 1405 OSHA 7
Physical description: Colorless, oily liquid with a sweet, musty odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, throat; head, drow; skin cracking; in animals: narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed 177','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3c4f1fe1e0abf9c62337dc8ef060963a77db36c2e76ae67ea060a5d60f89f9c9',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0353-isobutyronitrile','Isobutyronitrile','September 2007, third printing','Publication 2005-149, PDF page 208',NULL,'78-82-0','Isobutyronitrile',NULL,'NIOSH 1606 (adapt)','Isopropyl cyanide, 2-Methylpropanenitrile, 2-Methylpropionitrile','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 208.
Formula: (CH3)2CHCN
RTECS: TZ4900000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 8 ppm (22 mg/m3) OSHA PEL: none
Measurement methods: NIOSH 1606 (adapt)
Physical description: Colorless liquid with an almond-like odor. [Note: Forms cyanide in the body.]
Incompatibilities and reactivities: Oxidizers, reducing agents, strong acids & bases
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; head, dizz, lass, conf, convuls; dysp; abdom pain, nau, vomit TO: Eyes, skin, resp sys, CNS, CVS
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','454e052d15922b670e440f639980c3f99c75b4d5dfc26810bcf6545e49c41ef3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0354-isooctyl-alcohol','Isooctyl alcohol','September 2007, third printing','Publication 2005-149, PDF page 208',NULL,'26952-21-6','Isooctyl alcohol',NULL,'OSHA PV2033','Isooctanol, Oxooctyl alcohol [Note: A mixture of closely related isomeric, primary alcohols with branched chains such as 2-Ethylhexanol, CH3(CH2)3CH(CH2CH3)CH2OH.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 208.
Formula: C7H15CH2OH
RTECS: NS7700000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 50 ppm (270 mg/m3) [skin] OSHA PEL†: none
Measurement methods: OSHA PV2033
Physical description: Clear, colorless liquid.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; eye, skin burns TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 178','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5cc6121657be17edabdd4c3764a588acdf1fac18eac626b43dcaef057765e530',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0355-isophorone','Isophorone','September 2007, third printing','Publication 2005-149, PDF page 209',NULL,'78-59-1','Isophorone',NULL,'NIOSH 2508, 2556 OSHA 7','Isoacetophorone; 3,5,5-Trimethyl-2-cyclohexenone; 3,5,5-Trimethyl-2-cyclo-hexen-1-one','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 209.
Formula: C9H14O
RTECS: GW7700000
IDLH: 200 ppm
Exposure limits: NIOSH REL: TWA 4 ppm (23 mg/m3) OSHA PEL†: TWA 25 ppm (140 mg/m3)
Measurement methods: NIOSH 2508, 2556 OSHA 7
Physical description: Colorless to white liquid with a peppermint-like odor.
Incompatibilities and reactivities: Oxidizers, strong alkalis, amines
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose, throat; head, nau, dizz, lass, mal, narco; derm; in animals: kidney, liver damage TO: Eyes, skin, resp sys, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b60729db0a807716adc01f770c32a73309f2466e0631ae4aa1d8d4bf132dd24a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0356-isophorone-diisocyanate','Isophorone diisocyanate','September 2007, third printing','Publication 2005-149, PDF page 209',NULL,'4098-71-9','Isophorone diisocyanate',NULL,'NIOSH 5525 OSHA PV2034','IPDI; 3-Isocyanatomethyl-3,5,5-trimethylcyclohexyl-isocyanate; Isophorone diamine diisocyanate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 209.
Formula: C12H18N2O2
RTECS: NQ9370000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.005 ppm (0.045 mg/m3) [skin] ST 0.02 ppm (0.180 mg/m3) OSHA PEL†: none
Measurement methods: NIOSH 5525 OSHA PV2034
Physical description: Colorless to slightly yellow liquid with a pungent odor.
Incompatibilities and reactivities: Water, alcohols, phenols, amines, mercaptans, amides, urethanes, ureas [Note: Reacts with water to form carbon dioxide.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; chest tight, dysp, cough, sore throat; bron, wheez, pulm edema; possible resp sens, asthma TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','47a07be39819ed04d603969048148a4c865046450577db6ea70c6133e70c66ed',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0357-2-isopropoxyethanol','2-Isopropoxyethanol','September 2007, third printing','Publication 2005-149, PDF page 210',NULL,'109-59-1','2-Isopropoxyethanol',NULL,'None available','Ethylene glycol isopropyl ether, β-Hydroxyethyl isopropyl ether, Isopropyl Cellosolve®, Isopropyl glycol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 210.
Formula: (CH3)2CHOCH2CH2OH
RTECS: KL5075000
IDLH: N.D.
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless liquid with a mild, ethereal odor.
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: In animals: irrit eyes, skin; hema, anemia, pulm edema TO: Eyes, skin, resp sys, blood
First aid: Eye: Irr immed Skin: Water wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','eef391a8b8ded627ad79dda1a3ecf9fe7996fbf65d9343e88f18038f29e0500d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0358-isopropyl-acetate','Isopropyl acetate','September 2007, third printing','Publication 2005-149, PDF page 210',NULL,'108-21-4','Isopropyl acetate',NULL,'NIOSH 1454, 1460 OSHA 7','Isopropyl ester of acetic acid, 1-Methylethyl ester of acetic acid, 2-Propyl acetate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 210.
Formula: CH3COOCH(CH3)2
RTECS: AI4930000
IDLH: 1800 ppm
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: TWA 250 ppm (950 mg/m3)
Measurement methods: NIOSH 1454, 1460 OSHA 7
Physical description: Colorless liquid with a fruity odor.
Incompatibilities and reactivities: Nitrates; strong oxidizers, alkalis & acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose; derm; in animals: narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8c1c610acab99274b807498c69269c20b3eec8c79f9dcd84e895afe84863dcc2',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0359-isopropyl-alcohol','Isopropyl alcohol','September 2007, third printing','Publication 2005-149, PDF page 211',NULL,'67-63-0','Isopropyl alcohol',NULL,'NIOSH 1400 OSHA 109','Dimethyl carbinol, IPA, Isopropanol, 2-Propanol, sec-Propyl alcohol, Rubbing alcohol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 211.
Formula: (CH3)2CHOH
RTECS: NT8050000
IDLH: 2000 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 400 ppm (980 mg/m3) ST 500 ppm (1225 mg/m3) OSHA PEL†: TWA 400 ppm (980 mg/m3)
Measurement methods: NIOSH 1400 OSHA 109
Physical description: Colorless liquid with the odor of rubbing alcohol.
Incompatibilities and reactivities: Strong oxidizers, acetaldehyde, chlorine, ethylene oxide, acids, isocyanates
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose, throat; drow, dizz, head; dry cracking skin; in animals: narco TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b88f1af417255738605339a3a1115877759d2dd6b1f9451b3b1d744e4437c0df',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0360-isopropylamine','Isopropylamine','September 2007, third printing','Publication 2005-149, PDF page 211',NULL,'75-31-0','Isopropylamine',NULL,'NIOSH S147 (II-3)','2-Aminopropane, Monoisopropylamine, 2-Propylamine, sec-Propylamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 211.
Formula: (CH3)2CHNH2
RTECS: NT8400000
IDLH: 750 ppm
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: TWA 5 ppm (12 mg/m3)
Measurement methods: NIOSH S147 (II-3)
Physical description: Colorless liquid with an ammonia-like odor. [Note: A gas above 91°F.]
Incompatibilities and reactivities: Strong acids, strong oxidizers, aldehydes, ketones, epoxides
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; pulm edema; vis dist; eye, skin burns; derm TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','50b7577ce3cc600f07fd6e447ec2193cf7a9710c107defaa0289051f7957f41e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0361-n-isopropylaniline','N-Isopropylaniline','September 2007, third printing','Publication 2005-149, PDF page 212',NULL,'768-52-5','N-Isopropylaniline',NULL,'OSHA 78','N-IPA, Isopropylaniline, N-(1-Methylethyl)-benzenamine, N-Phenylisopropylamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 212.
Formula: C6H5NHCH(CH3)2
RTECS: BY4190000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 2 ppm (10 mg/m3) [skin] OSHA PEL†: none
Measurement methods: OSHA 78
Physical description: Clear, yellowish liquid with a sweet, aromatic odor.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; head, lass, dizz; cyan; ataxia; dysp on effort; tacar; methemo TO: Eyes, skin, resp sys, blood, CVS, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e238976751efbef0b924cefc55520da4137ea67ade4330221265fb8be259c1cf',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0362-isopropyl-ether','Isopropyl ether','September 2007, third printing','Publication 2005-149, PDF page 212',NULL,'108-20-3','Isopropyl ether',NULL,'NIOSH 1618 OSHA 7','Diisopropyl ether, Diisopropyl oxide, 2-Isopropoxy propane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 212.
Formula: (CH3)2CHOCH(CH3)2
RTECS: TZ5425000
IDLH: 1400 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 500 ppm (2100 mg/m3) OSHA PEL: TWA 500 ppm (2100 mg/m3)
Measurement methods: NIOSH 1618 OSHA 7
Physical description: Colorless liquid with a sharp, sweet, ether-like odor.
Incompatibilities and reactivities: Strong oxidizers, acids [Note: Unstable peroxides may form on long contact with air.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose; resp discomfort; derm; in animals: drow, dizz, uncon, narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5605936489314cf152856c374cd202fba1362d98ce3d796d119ea8ec2aceeb59',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0363-isopropyl-glycidyl-ether','Isopropyl glycidyl ether','September 2007, third printing','Publication 2005-149, PDF page 213',NULL,'4016-14-2','Isopropyl glycidyl ether',NULL,'NIOSH 1620 OSHA 7','1,2-Epoxy-3-isopropoxypropane; IGE; Isopropoxymethyl oxirane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 213.
Formula: C6H12O2
RTECS: TZ3500000
IDLH: 400 ppm
Exposure limits: NIOSH REL: C 50 ppm (240 mg/m3) [15-minute] OSHA PEL†: TWA 50 ppm (240 mg/m3)
Measurement methods: NIOSH 1620 OSHA 7
Physical description: Colorless liquid.
Incompatibilities and reactivities: Strong oxidizers, strong caustics [Note: May form explosive peroxides upon exposure to air or light.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; skin sens; possible hemato, repro effects TO: Eyes, skin, resp sys, blood, repro sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ae6b28493359e42b801467edb85ad83e32a3520b65e16b41f1f651bdd69653a4',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0364-kaolin','Kaolin','September 2007, third printing','Publication 2005-149, PDF page 213',NULL,'1332-58-7','Kaolin',NULL,'NIOSH 0500, 0600','China clay, Clay, Hydrated aluminum silicate, Hydrite, Porcelain clay [Note: Main constituent of Kaolin is Kaolinite (Al2Si2O5(OH)4).]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 213.
RTECS: GF1670500
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: White to yellowish or grayish powder. [Note: When moistened, darkens & develops a clay-like odor.]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Chronic pulm fib, stomach granuloma TO: Resp sys, stomach
First aid: Eye: Irr immed Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7ed38a105b7b3fe5588460b0deb0f9961868eb571be80dea7474b567e6f49592',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0365-kepone','Kepone','September 2007, third printing','Publication 2005-149, PDF page 214',NULL,'143-50-0','Kepone',NULL,'NIOSH 5508','Chlordecone; Decachlorooctahydro-1,3,4-metheno-2H-cyclobuta(cd)-pentalen-2-one; Decachlorooctahydro-kepone-2-one; Decachlorotetrahydro-4,7-methanoindeneone','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 214.
Formula: C10Cl10O
RTECS: PC8575000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca TWA 0.001 mg/m3 See Appendix A OSHA PEL: none
Measurement methods: NIOSH 5508
Physical description: Tan to white, crystalline, odorless solid. [insecticide]
Incompatibilities and reactivities: Acids, acid fumes
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Head, anxi, tremor; liver, kidney damage; vis dist; ataxia, chest pain, skin eryt; testicular atrophy, low sperm count; [carc] TO: Eyes, skin, resp sys, CNS, liver, kidneys, repro sys [in animal: liver cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7e40ca5e4e2a665be9306da83fa3e24878b9ecaa0dc8337f114a8654636fa59f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0366-kerosene','Kerosene','September 2007, third printing','Publication 2005-149, PDF page 214',NULL,'8008-20-6','Kerosene',NULL,'NIOSH 1550','Fuel Oil No. 1, Range oil [Note: A refined petroleum solvent (predominantly C9-C16), which typically is 25% normal paraffins, 11% branched paraffins, 30% monocycloparaffins, 12% dicycloparaffins, 1% tricycloparaffins, 16% mononuclear aromatics, and 5% dinuclear aromatics.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 214.
RTECS: OA5500000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 100 mg/m3 OSHA PEL: none
Measurement methods: NIOSH 1550
Physical description: Colorless to yellowish, oily liquid with a strong, characteristic odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; burning sensation in chest; head, nau, lass, restless, inco, conf, drow; vomit, diarr; derm; chemical pneu (aspir liquid) TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','22bfbdf09b51ef6d9eafc0688d1c15e5cc8beeef49417fb2262b41d273aee24c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0367-ketene','Ketene','September 2007, third printing','Publication 2005-149, PDF page 215',NULL,'463-51-4','Ketene',NULL,'NIOSH S92 (II-2)','Carbomethene, Ethenone, Keto-ethylene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 215.
Formula: CH2=CO
RTECS: OA7700000
IDLH: 5 ppm
Exposure limits: NIOSH REL: TWA 0.5 ppm (0.9 mg/m3) ST 1.5 ppm (3 mg/m3) OSHA PEL†: TWA 0.5 ppm (0.9 mg/m3)
Measurement methods: NIOSH S92 (II-2)
Physical description: Colorless gas with a penetrating odor.
Incompatibilities and reactivities: Water, alcohols, ammonia [Note: Readily polymerizes. Reacts with water to form acetic acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, nose, throat, resp sys; pulm edema TO: Eyes, skin, resp sys
First aid: Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','447da71bd384f57513bc534abac8a43fe42af26cc3689eb3c94b62d03ea1f5ce',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0368-lead','Lead','September 2007, third printing','Publication 2005-149, PDF page 215',NULL,'7439-92-1','Lead',NULL,'NIOSH 7082, 7105, 7300, 7301, 7303, 7700, 7701, 7702, 9102, 9105 OSHA ID121, ID125G, ID206','Lead metal, Plumbum','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 215.
Formula: Pb
RTECS: OF7525000
IDLH: 100 mg/m3 (as Pb)
Exposure limits: NIOSH REL*: TWA 0.050 mg/m3 See Appendix C OSHA PEL*: [1910.1025] TWA 0.050 mg/m3 See Appendix C [*Note: The REL and PEL also apply to other lead compounds (as Pb) -- see Appendix C.]
Measurement methods: NIOSH 7082, 7105, 7300, 7301, 7303, 7700, 7701, 7702, 9102, 9105 OSHA ID121, ID125G, ID206
Physical description: A heavy, ductile, soft, gray solid.
Incompatibilities and reactivities: Strong oxidizers, hydrogen peroxide, acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Lass, insom; facial pallor; anor, low-wgt, malnut; constip, abdom pain, colic; anemia; gingival lead line; tremor; para wrist, ankles; encephalopathy; kidney disease; irrit eyes; hypotension TO: Eyes, GI tract, CNS, kidneys, blood, gingival tissue
First aid: Eye: Irr immed Skin: Soap flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9d067fd6d00315f438cb0b7ae3c4d2cb41302162d19450fd29d2ad5c0f1b079d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0369-limestone','Limestone','September 2007, third printing','Publication 2005-149, PDF page 216',NULL,'1317-65-3','Limestone',NULL,'NIOSH 0500, 0600','Calcium carbonate, Natural calcium carbonate [Note: Calcite & aragonite are commercially important natural calcium carbonates.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 216.
Formula: CaCO3
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: Odorless, white to tan powder.
Incompatibilities and reactivities: Fluorine, magnesium, acids, alum, ammonium salts
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, muc memb; cough, sneez, rhin; lac TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','cdfa7a33365cf5cd4470dcb07144636668b84d1a389d91e5a1c9567df4e6a546',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0370-lindane','Lindane','September 2007, third printing','Publication 2005-149, PDF page 216',NULL,'58-89-9','Lindane',NULL,'NIOSH 5502','BHC; HCH; γ-Hexachlorocyclohexane; gamma isomer of 1,2,3,4,5,6-Hexachlorocyclohexane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 216.
Formula: C6H6Cl6
RTECS: GV4900000
IDLH: 50 mg/m3
Exposure limits: NIOSH REL: TWA 0.5 mg/m3 [skin] OSHA PEL: TWA 0.5 mg/m3 [skin]
Measurement methods: NIOSH 5502
Physical description: White to yellow, crystalline powder with a slight, musty odor. [pesticide]
Incompatibilities and reactivities: Corrosive to metals
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; head; nau; clonic convuls; resp difficulty; cyan; aplastic anemia; musc spasm; in animals: liver, kidney damage TO: Eyes, skin, resp sys, CNS, blood, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3c9d7a0add8317f40d7017b2d4de65080a59545fc8803689add4fef9a291c025',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0371-lithium-hydride','Lithium hydride','September 2007, third printing','Publication 2005-149, PDF page 217',NULL,'7580-67-8','Lithium hydride',NULL,'OSHA ID121','Lithium monohydride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 217.
Formula: LiH
RTECS: OJ6300000
IDLH: 0.5 mg/m3
Exposure limits: NIOSH REL: TWA 0.025 mg/m3 OSHA PEL: TWA 0.025 mg/m3
Measurement methods: OSHA ID121
Physical description: Odorless, off-white to gray, translucent, crystalline mass or white powder.
Incompatibilities and reactivities: Strong oxidizers, halogenated hydrocarbons, acids, water [Note: May ignite SPONTANEOUSLY in air and may reignite after fire is extinguished. Reacts with water to form hydrogen & lithium hydroxide.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin; eye, skin burns; mouth, esophagus burns (if ingested); nau; musc twitches; mental conf; blurred vision TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Brush (DO NOT WASH) Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','caca1cc08e6ca1311047ce6f8ac9b56eb890baeebfc20ddb28fed5fe9744a4d6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0372-l-p-g','L.P.G.','September 2007, third printing','Publication 2005-149, PDF page 217',NULL,'68476-85-7','L.P.G.',NULL,'NIOSH S93 (II-2)','Bottled gas, Compressed petroleum gas, Liquefied hydrocarbon gas, Liquefied petroleum gas, LPG [Note: A fuel mixture of propane, propylene, butanes & butylenes.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 217.
Formula: C3H8/C3H6/C4H10/C4H8
RTECS: SE7545000
IDLH: 2000 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 1000 ppm (1800 mg/m3) OSHA PEL: TWA 1000 ppm (1800 mg/m3)
Measurement methods: NIOSH S93 (II-2)
Physical description: Colorless, noncorrosive, odorless gas when pure. [Note: A foul-smelling odorant is usually added. Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Strong oxidizers, chlorine dioxide
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Dizz, drow, asphy; liquid: frostbite TO: Resp sys, CNS
First aid: Eye: Irr immed (liquid) Skin: Water flush immed (liquid) Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e964c1165b8f0c82067ac3d166962b33702c0b9a58663bd54a721e501820306d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0373-magnesite','Magnesite','September 2007, third printing','Publication 2005-149, PDF page 218',NULL,'546-93-0','Magnesite',NULL,'NIOSH 0500, 0600','Carbonate magnesium, Hydromagnesite, Magnesium carbonate, Magnesium(II) carbonate [Note: Magnesite is a naturally-occurring form of magnesium carbonate.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 218.
Formula: MgCO3
RTECS: OM2470000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: White, odorless, crystalline powder.
Incompatibilities and reactivities: Acids, formaldehyde
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, resp sys; cough TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4c60c15257b86f2ccbe395a03166307ee5b7f32d2ea53361117d9862d37daef9',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0374-magnesium-oxide-fume','Magnesium oxide fume','September 2007, third printing','Publication 2005-149, PDF page 218',NULL,'1309-48-4','Magnesium oxide fume',NULL,'NIOSH 7300, 7301, 7303 OSHA ID121','Magnesia fume','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 218.
Formula: MgO
RTECS: OM3850000
IDLH: 750 mg/m3
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: TWA 15 mg/m3
Measurement methods: NIOSH 7300, 7301, 7303 OSHA ID121
Physical description: Finely divided white particulate dispersed in air. [Note: Exposure may occur when magnesium is burned, thermally cut, or welded upon.]
Incompatibilities and reactivities: Chlorine trifluoride, phosphorus pentachloride
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, nose; metal fume fever: cough, chest pain, flu-like fever TO: Eyes, resp sys
First aid: Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','da8e5d82c37c878f25b965df807506c698340471d156e8cfd2815f6bd3c80a3d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0375-malathion','Malathion','September 2007, third printing','Publication 2005-149, PDF page 219',NULL,'121-75-5','Malathion',NULL,'NIOSH 5600 OSHA 62','S-[1,2-bis(ethoxycarbonyl) ethyl]O,O-dimethyl-phosphorodithioate; Diethyl (dimethoxyphosphinothioylthio) succinate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 219.
Formula: C10H19O6PS2
RTECS: WM8400000
IDLH: 250 mg/m3
Exposure limits: NIOSH REL: TWA 10 mg/m3 [skin] OSHA PEL†: TWA 15 mg/m3 [skin]
Measurement methods: NIOSH 5600 OSHA 62
Physical description: Deep-brown to yellow liquid with a garlic-like odor. [insecticide] [Note: A solid below 37°F.]
Incompatibilities and reactivities: Strong oxidizers, magnesium, alkaline pesticides [Note: Corrosive to metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; miosis, aching eyes, blurred vision, lac; salv; anor, nau, vomit, abdom cramps, diarr, dizz, conf, ataxia; rhin, head; chest tight, wheez, lar spasm TO: Eyes, skin, resp sys, liver, blood chol, CNS, CVS, GI tract
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f4f18ba1084fd821a4fed873e63ce51d6a2e5c989cebaaf65135c40ea09bf223',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0376-maleic-anhydride','Maleic anhydride','September 2007, third printing','Publication 2005-149, PDF page 219',NULL,'108-31-6','Maleic anhydride',NULL,'NIOSH 3512 OSHA 25, 86','cis-Butenedioic anhydride; 2,5-Furanedione; Maleic acid anhydride; Toxilic anhydride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 219.
Formula: C4H2O3
RTECS: ON3675000
IDLH: 10 mg/m3
Exposure limits: NIOSH REL: TWA 1 mg/m3 (0.25 ppm) OSHA PEL: TWA 1 mg/m3 (0.25 ppm)
Measurement methods: NIOSH 3512 OSHA 25, 86
Physical description: Colorless needles, white lumps, or pellets with an irritating, choking odor.
Incompatibilities and reactivities: Strong oxidizers, water, alkalis, metals, caustics, and amines above 150°F [Note: Reacts slowly with water (hydrolyzes) to form maleic acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit nose, upper resp sys; conj; photo, double vision; bronchial asthma; derm TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','508a68a02df5d81d2dd21dcfb9c6c907c78ec65ca57aa5288add245b7cb57dea',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0377-malonaldehyde','Malonaldehyde','September 2007, third printing','Publication 2005-149, PDF page 220',NULL,'542-78-9','Malonaldehyde',NULL,'None available','Malonic aldehyde; Malonodialdehyde; Propanedial; 1,3-Propanedial [Note: Pure Malonaldehyde is unstable and may be used as its sodium salt.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 220.
Formula: CHOCH2CHO
RTECS: TX6475000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A See Appendix C (Aldehydes) OSHA PEL: none
Measurement methods: None available
Physical description: Solid (needles).
Incompatibilities and reactivities: Proteins [Note: Pure compound is stable under neutral conditions, but not under acidic conditions.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; CNS depres; [carc] TO: Eyes, skin, resp sys, CNS [in animals: thyroid gland tumors]
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','14d0b70205f03dcdbe0a6a6e1681c9152e75239027b009579c257f2fb261c1c7',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0378-malononitrile','Malononitrile','September 2007, third printing','Publication 2005-149, PDF page 220',NULL,'109-77-3','Malononitrile',NULL,'NIOSH Nitriles Criteria Document','Cyanoacetonitrile, Dicyanomethane, Malonic dinitrile','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 220.
Formula: NCCH2CN
RTECS: OO3150000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 3 ppm (8 mg/m3) OSHA PEL: none
Measurement methods: NIOSH Nitriles Criteria Document
Physical description: White powder or colorless crystals. [Note: Melts above 90°F. Forms cyanide in the body.]
Incompatibilities and reactivities: Strong bases [Note: May polymerize violently on prolonged heating at 265°F, or in contact with strong bases at lower temperatures.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; head, dizz, lass, conf, convuls; dysp; abdom pain, nau, vomit TO: Eyes, skin, resp sys, CNS, CVS
First aid: Eye: Irr immed Skin: Water wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','338f5ef081d944dfacad4d2ae4548cd0027253bb4c773c2076d94f41f17e2d36',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0379-manganese-compounds-and-fume-as-mn','Manganese compounds and fume (as Mn)','September 2007, third printing','Publication 2005-149, PDF page 221',NULL,'7439-96-5','Manganese compounds and fume (as Mn)',NULL,NULL,'Manganese metal: Colloidal manganese, Manganese-55 Synonyms of other compounds vary depending upon the specific manganese compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 221.
Formula: Mn (metal)
RTECS: OO9275000
IDLH: 500 mg/m 3 (as Mn)
Exposure limits: NIOSH REL*: TWA 1 mg/m3 ST 3 mg/m3 [*Note: Also see specific listings for Manganese cyclopentadienyl tricarbonyl, Methyl cyclopentadienyl manganese tricarbonyl, and Manganese tetroxide.] OSHA PEL*: C 5 mg/m 3 [*Note: Also see specific listings for Manganese cyclopentadienyl tricarbonyl and Methyl cyclopentadienyl manganese tricarbonyl.]
Physical description: A lustrous, brittle, silvery solid. Measurement Methods (see Table 1): NIOSH 7300, 7301, 7303, 9102 OSHA ID121, ID125G
Incompatibilities and reactivities: Oxidizers [Note: Will react with water or steam to produce hydrogen.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing SY: Parkinson''s; asthenia, insom, mental conf; metal fume fever: dry throat, cough, chest tight, dysp, rales, flu-like fever; low-back pain; vomit; mal; lass; kidney damage TO: Resp sys, CNS, blood, kidneys
First aid: Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','576d98fa9c0cd7e1b7e458102d764e01d88aaf244f4d4210807c59969c4282d5',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0380-manganese-cyclopentadienyl-tricarbonyl-as-mn','Manganese cyclopentadienyl tricarbonyl (as Mn)','September 2007, third printing','Publication 2005-149, PDF page 221',NULL,'12079-65-1','Manganese cyclopentadienyl tricarbonyl (as Mn)',NULL,'None available','Cyclopentadienylmanganese tricarbonyl, Cyclopentadienyl tricarbonyl manganese, MCT','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 221.
Formula: C5H5Mn(CO)3
RTECS: OO9720000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 [skin] OSHA PEL†: C 5 mg/m3
Measurement methods: None available
Physical description: Yellow, crystalline solid with a characteristic odor. [Note: An antiknock additive for gasoline. May be found in an oil & gaseous solution.]
Incompatibilities and reactivities: Oxygen
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: In animals: irrit skin; pulm edema; convuls; CNS, resp sys, kidney changes; decr resistance to infection TO: Skin, resp sys, CNS, kidneys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c5e2fcefadd591b85d586820ba21f8cce19bbd145093b3a555f047d52c07ba50',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0381-manganese-tetroxide-as-mn','Manganese tetroxide (as Mn)','September 2007, third printing','Publication 2005-149, PDF page 222',NULL,'1317-35-7','Manganese tetroxide (as Mn)',NULL,'NIOSH 7300, 7301, 7303, 9102 OSHA ID121, ID125G','Manganese oxide, Manganomanganic oxide, Trimanganese tetraoxide, Trimanganese tetroxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 222.
Formula: Mn3O4
RTECS: OP0895000
IDLH: N.D.
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: C 5 mg/m3
Measurement methods: NIOSH 7300, 7301, 7303, 9102 OSHA ID121, ID125G
Physical description: Brownish-black powder. [Note: Fumes are generated whenever manganese oxides are heated strongly in air.]
Incompatibilities and reactivities: Soluble in hydrochloric acid (liberates chlorine gas)
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Asthenia, insom, mental conf; low-back pain; vomit; mal, lass; kidney damage; pneu TO: Resp sys, CNS, blood, kidneys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','813f8a1fd510cf61ed70f21b17d69a48854c671c28edc2d997f7a5a58f30a037',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0382-marble','Marble','September 2007, third printing','Publication 2005-149, PDF page 222',NULL,'1317-65-3','Marble',NULL,'NIOSH 0500, 0600','Calcium carbonate, Natural calcium carbonate [Note: Marble is a metamorphic form of calcium carbonate.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 222.
Formula: CaCO3
RTECS: EV9580000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: Odorless, white powder.
Incompatibilities and reactivities: Fluorine, magnesium, acids, alum, ammonium salts
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, muc memb, upper resp sys; cough, sneez, rhin; lac TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c965857668dcb90fbf6382ada7cf590412baedabc0877eb4cbb303043ea62a36',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0383-mercury-compounds-except-organo-alkyls-as-hg','Mercury compounds [except (organo) alkyls] (as Hg)','September 2007, third printing','Publication 2005-149, PDF page 223',NULL,'7439-97-6','Mercury compounds [except (organo) alkyls] (as Hg)',NULL,'NIOSH 6009 OSHA ID140','Mercury metal: Colloidal mercury, Metallic mercury, Quicksilver Synonyms of “other” Hg compounds vary depending upon the specific compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 223.
Formula: Hg (metal)
RTECS: OV4550000
IDLH: 10 mg/m 3 (as Hg)
Exposure limits: NIOSH REL: Hg Vapor: TWA 0.05 mg/m3 [skin] OSHA PEL†: C 0.1 mg/m3 Other: C 0.1 mg/m3 [skin]
Measurement methods: NIOSH 6009 OSHA ID140
Physical description: Metal: Silver-white, heavy, odorless liquid. [Note: “Other” Hg compounds include all inorganic & aryl Hg compounds except (organo) alkyls.]
Incompatibilities and reactivities: Acetylene, ammonia, chlorine dioxide, azides, calcium (amalgam formation), sodium carbide, lithium, rubidium, copper Respirator Recommendations (see Tables Mercury vapor: 3 and 4): NIOSH 0.5 mg/m 3: CcrS†/Sa 1.25 mg/m3: Sa:Cf/PaprS†(canister) 2.5 mg/m3: CcrFS†/GmFS†/SaT:Cf/ PaprTS(canister)/ScbaF/SaF 10 mg/m3: Sa:Pd,Pp §: ScbaF:Pd,Pp/SaF:Pd,Pp:AScba Escape: GmFS/ScbaE Other mercury compounds: NIOSH/OSHA 1 mg/m3: CcrS†/Sa 2.5 mg/m3: Sa:Cf/PaprS†(canister) 5 mg/m3: CcrFS†/GmFS†/SaT:Cf/ PaprTS(canister)/ScbaF/SaF 10 mg/m3: Sa:Pd,Pp §: ScbaF:Pd,Pp/SaF:Pd,Pp:AScba Escape: GmFS/ScbaE
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; cough, chest pain, dysp, bron, pneu; tremor, insom, irrity, indecision, head, lass; stomatitis, salv; GI dist, anor, low-wgt; prot TO: Eyes, skin, resp sys, CNS, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','49a0090a7e5a92d7040f4af16800ee515972b818f6455d4bf3ba2519a716d2d6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0384-mercury-organo-alkyl-compounds-as-hg','Mercury (organo) alkyl compounds (as Hg)','September 2007, third printing','Publication 2005-149, PDF page 223',NULL,NULL,'Mercury (organo) alkyl compounds (as Hg)',NULL,'None available','Synonyms vary depending upon the specific (organo) alkyl mercury compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 223.
IDLH: 2 mg/m3 (as Hg)
Exposure limits: NIOSH REL: TWA 0.01 mg/m3 OSHA PEL†: TWA 0.01 mg/m3 ST 0.03 mg/m3 [skin] C 0.04 mg/m3
Measurement methods: None available
Physical description: Appearance and odor vary depending upon the specific (organo) alkyl mercury compound.
Incompatibilities and reactivities: Strong oxidizers such as chlorine
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Pares; ataxia, dysarthria; vision, hearing dist; spasticity, jerking limbs; dizz; salv; lac; nau, vomit, diarr, constip; skin burns; emotional dist; kidney inj; possible terato effects TO: Eyes, skin, CNS, PNS, kidneys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3a1b4833169d469369645e4018d1d6748f2c581d971aeada5009c66b3e3b33c3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0385-mesityl-oxide','Mesityl oxide','September 2007, third printing','Publication 2005-149, PDF page 224',NULL,'141-79-7','Mesityl oxide',NULL,'NIOSH 1301, 2553 OSHA 7','Isobutenyl methyl ketone, Isopropylideneacetone, Methyl isobutenyl ketone, 4-Methyl-3-penten-2-one','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 224.
Formula: (CH3)2C=CHCOCH3
RTECS: SB4200000
IDLH: 1400 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 10 ppm (40 mg/m3) OSHA PEL†: TWA 25 ppm (100 mg/m3)
Measurement methods: NIOSH 1301, 2553 OSHA 7
Physical description: Oily, colorless to light-yellow liquid with a peppermint- or honey-like odor.
Incompatibilities and reactivities: Oxidizers, acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; narco, coma; in animals: liver, kidney damage; CNS effects TO: Eyes, skin, resp sys, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','23e5fd21a9c29fabddc47586eb12b89be6a3ccd5e3c6f2f926a3d393ae8e3fd1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0386-methacrylic-acid','Methacrylic acid','September 2007, third printing','Publication 2005-149, PDF page 224',NULL,'79-41-4','Methacrylic acid',NULL,'OSHA PV2005','Methacrylic acid (glacial), Methacrylic acid (inhibited), α-Methacrylic acid, 2-Methylacrylic acid, 2-Methylpropenoic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 224.
Formula: CH2=C(CH3)COOH
RTECS: OZ2975000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 20 ppm (70 mg/m3) [skin] OSHA PEL†: none
Measurement methods: OSHA PV2005
Physical description: Colorless liquid or solid (below 61°F) with an acrid, repulsive odor.
Incompatibilities and reactivities: Oxidizers, elevated temperatures, hydrochloric acid [Note: Typically contains 100 ppm of the monomethyl ether of hydroquinone to prevent polymerization.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, muc memb; eye, skin burns TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','cb4fe9a0f97aef41c3abd5cea9a6173440b8a6204f6038900ae1c5da3db455eb',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0387-methomyl','Methomyl','September 2007, third printing','Publication 2005-149, PDF page 225',NULL,'16752-77-5','Methomyl',NULL,'NIOSH 5601','Lannate®, Methyl N-((methylamino)carbonyl)oxy)ethanimidothioate, S-Methyl-N-(methylcarbamoyloxy)thioacetimidate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 225.
RTECS: AK2975000
IDLH: N.D. CH3C(SCH3)NOC(O)NHCH3
Exposure limits: NIOSH REL: TWA 2.5 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 5601
Physical description: White, crystalline solid with a slight, sulfur-like odor. [insecticide]
Incompatibilities and reactivities: Strong bases
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes; blurred vision, miosis; salv; abdom cramps, nau, vomit; dysp; lass, musc twitch; liver, kidney damage TO: Eyes, resp sys, CNS, CVS, liver, kidneys, blood chol
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5655a80ecec636bfb543447750cea0c677f95449a85c3af333aff607d6155b46',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0388-methoxychlor','Methoxychlor','September 2007, third printing','Publication 2005-149, PDF page 225',NULL,'72-43-5','Methoxychlor',NULL,'NIOSH S371 (II-4) OSHA PV2038','p,p''-Dimethoxydiphenyltrichloroethane; DMDT; Methoxy-DDT; 2,2-bis(p-Methoxyphenyl)-1,1,1-trichloroethane; 1,1,1-Trichloro-2,2-bis-(p-methoxyphenyl)ethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 225.
Formula: (C6H4OCH3)2CHCCl3
RTECS: KJ3675000
IDLH: Ca [5000 mg/m3]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL†: TWA 15 mg/m3
Measurement methods: NIOSH S371 (II-4) OSHA PV2038
Physical description: Colorless to light-yellow crystals with a slight, fruity odor. [insecticide]
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing SY: In animals: fasc, trembling, convuls; kidney, liver damage; [carc] TO: CNS, liver, kidneys [in animals: liver & ovarian cancer]
First aid: Skin: Soap wash Breath: Fresh air Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c0ad0bd1ed41a559c736b36e409c9689065fbe7100fbb59786e6e4396ddb00a2',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0389-methoxyflurane','Methoxyflurane','September 2007, third printing','Publication 2005-149, PDF page 226',NULL,'76-38-0','Methoxyflurane',NULL,'None available','2,2-Dichloro-1,1-difluoroethyl methyl ether; 2,2-Dichloro-1,1-difluoro-1-methoxyethane; Methoflurane; Methoxyfluorane; Penthrane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 226.
Formula: CHCl2CF2OCH3
RTECS: KN7820000
IDLH: N.D.
Exposure limits: NIOSH REL*: C 2 ppm (13.5 mg/m3) [60-minute] [*Note: REL for exposure to waste anesthetic gas.] OSHA PEL: none
Measurement methods: None available
Physical description: Colorless liquid with a fruity odor. [inhalation anesthetic]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes; CNS depres, analgesia, anes, convuls, resp depres; liver, kidney inj; in animals: repro, terato effects TO: Eyes, CNS, liver, kidneys, repro sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8f18f8392a4f1eda7c5632508aeb89f0fd536253eae8c8be034ac3f32ac5e260',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0390-4-methoxyphenol','4-Methoxyphenol','September 2007, third printing','Publication 2005-149, PDF page 226',NULL,'150-76-5','4-Methoxyphenol',NULL,'None available','Hydroquinone monomethyl ether, p-Hydroxyanisole, Mequinol, p-Methoxyphenol, Monomethyl ether hydroquinone','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 226.
Formula: CH3OC6H4OH
RTECS: SL7700000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless to white, waxy solid with an odor of caramel & phenol.
Incompatibilities and reactivities: Strong oxidizers, strong bases, acid chlorides, acid anhydrides
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat, upper resp sys; eye, skin burns; CNS depres TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bc308002eb0a5a14f639e60c512d2ea28abc3613e720b2782a552e6d86e0041a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0391-methyl-acetate','Methyl acetate','September 2007, third printing','Publication 2005-149, PDF page 227',NULL,'79-20-9','Methyl acetate',NULL,'NIOSH 1458 OSHA 7','Methyl ester of acetic acid, Methyl ethanoate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 227.
Formula: CH3COOCH3
RTECS: AI9100000
IDLH: 3100 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 200 ppm (610 mg/m3) ST 250 ppm (760 mg/m3) OSHA PEL†: TWA 200 ppm (610 mg/m3)
Measurement methods: NIOSH 1458 OSHA 7
Physical description: Colorless liquid with a fragrant, fruity odor.
Incompatibilities and reactivities: Nitrates; strong oxidizers, alkalis & acids; water [Note: Reacts slowly with water to form acetic acid & methanol.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; head, drow; optic nerve atrophy; chest tight; in animals: narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','47db5926c36700d82c1af787e93c0e6f49d5cfeab437516e6bd0c5670bc69947',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0392-methyl-acetylene','Methyl acetylene','September 2007, third printing','Publication 2005-149, PDF page 227',NULL,'74-99-7','Methyl acetylene',NULL,'NIOSH S84 (II-5)','Allylene, Propine, Propyne, 1-Propyne','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 227.
Formula: CH3C≡CH
RTECS: UK4250000
IDLH: 1700 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 1000 ppm (1650 mg/m3) OSHA PEL: TWA 1000 ppm (1650 mg/m3)
Measurement methods: NIOSH S84 (II-5)
Physical description: Colorless gas with a sweet odor. [Note: A fuel that is shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Strong oxidizers (such as chlorine), copper alloys [Note: Can decompose explosively at 4.5 to 5.6 atmospheres of pressure.]
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Irrit resp sys; tremor, hyperexcitability, anes; liquid: frostbite TO: Resp sys, CNS
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d450f99960246c3e6540f5f46ea2d813198c15e4ab8eae7d477334e314ddfc00',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0393-methyl-acetylene-propadiene-mixture','Methyl acetylene-propadiene mixture','September 2007, third printing','Publication 2005-149, PDF page 228',NULL,'59355-75-8','Methyl acetylene-propadiene mixture',NULL,'NIOSH S85 (II-6) OSHA 7','MAPP gas, Methyl acetylene-allene mixture, Propadiene-methyl acetylene, Methyl acetylene-propadiene mixture (stabilized), Propyne-allene mixture, Propyne-propadiene mixture','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 228.
Formula: CH3≡CH/CH2=C=CH2
RTECS: UK4920000
IDLH: 3400 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 1000 ppm (1800 mg/m3) ST 1250 ppm (2250 mg/m3) OSHA PEL†: TWA 1000 ppm (1800 mg/m3)
Measurement methods: NIOSH S85 (II-6) OSHA 7
Physical description: Colorless gas with a strong, characteristic, foul odor. [Note: A fuel that is shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Strong oxidizers, copper alloys [Note: Forms explosive compounds at high pressure in contact with alloys containing more than 67% copper.]
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Irrit resp sys; excitement, conf, anes; liquid: frostbite TO: Resp sys, CNS
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0fd5ba35682ee6fd8cf6e622a0d268afabf4890960a370fc60802d099022c47b',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0394-methyl-acrylate','Methyl acrylate','September 2007, third printing','Publication 2005-149, PDF page 228',NULL,'96-33-3','Methyl acrylate',NULL,'NIOSH 1459, 2552 OSHA 92','Methoxycarbonylethylene, Methyl ester of acrylic acid, Methyl propenoate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 228.
Formula: CH2=CHCOOCH3
RTECS: AT2800000
IDLH: 250 ppm
Exposure limits: NIOSH REL: TWA 10 ppm (35 mg/m3) [skin] OSHA PEL: TWA 10 ppm (35 mg/m3) [skin]
Measurement methods: NIOSH 1459, 2552 OSHA 92
Physical description: Colorless liquid with an acrid odor.
Incompatibilities and reactivities: Nitrates, oxidizers such as peroxides, strong alkalis [Note: Polymerizes easily; usually contains an inhibitor such as hydroquinone.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, upper resp sys TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','36059c83348e4828f2687f82d9728272787a6f162b65ccae04e46a6d1e692e2b',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0395-methylacrylonitrile','Methylacrylonitrile','September 2007, third printing','Publication 2005-149, PDF page 229',NULL,'126-98-7','Methylacrylonitrile',NULL,'None available','2-Cyanopropene-1, 2-Cyano-1-propene, Isoprene cyanide, Isopropenylnitrile, Methacrylonitrile, α-Methylacrylonitrile, 2-Methylpropenenitrile','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 229.
Formula: CH2=C(CH3)CN
RTECS: UD1400000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1 ppm (3 mg/m3) [skin] OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless liquid with an odor like bitter almonds.
Incompatibilities and reactivities: Strong acids, strong oxidizers, alkali, light [Note: Polymerization may occur due to elevated temperature, visible light, or contact with a concentrated alkali.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; lac; in animals: convuls, loss of motor control in hind limbs TO: Eyes, skin, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e67ca787ced01225b7ff40d9126f7b14d8437e92bc92acca64a71e238ec8b8a3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0396-methylal','Methylal','September 2007, third printing','Publication 2005-149, PDF page 229',NULL,'109-87-5','Methylal',NULL,'NIOSH 1611','Dimethoxymethane, Formal, Formaldehyde dimethylacetal, Methoxymethyl methyl ether, Methylene dimethyl ether','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 229.
Formula: CH3OCH2OCH3
RTECS: PA8750000
IDLH: 2200 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 1000 ppm (3100 mg/m3) OSHA PEL: TWA 1000 ppm (3100 mg/m3)
Measurement methods: NIOSH 1611
Physical description: Colorless liquid with a chloroform-like odor.
Incompatibilities and reactivities: Strong oxidizers, acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; anes TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','dc636d37a1e650def5c6fbd35982322d14e846f7baa8a8d4f2a0c7aba25adf4d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0397-methyl-alcohol','Methyl alcohol','September 2007, third printing','Publication 2005-149, PDF page 230',NULL,'67-56-1','Methyl alcohol',NULL,'NIOSH 2000, 3800 OSHA 91','Carbinol, Columbian spirits, Methanol, Pyroligneous spirit, Wood alcohol, Wood naphtha, Wood spirit','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 230.
Formula: CH3OH
RTECS: PC1400000
IDLH: 6000 ppm
Exposure limits: NIOSH REL: TWA 200 ppm (260 mg/m3) ST 250 ppm (325 mg/m3) [skin] OSHA PEL†: TWA 200 ppm (260 mg/m3)
Measurement methods: NIOSH 2000, 3800 OSHA 91
Physical description: Colorless liquid with a characteristic pungent odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, upper resp sys; head, drow, dizz, nau, vomit; vis dist, optic nerve damage (blindness); derm TO: Eyes, skin, resp sys, CNS, GI tract
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','64f704e00da47c1611fdd02f326cf33cd1b0c1d1a682df871adf65160bfd9be4',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0398-methylamine','Methylamine','September 2007, third printing','Publication 2005-149, PDF page 230',NULL,'74-89-5','Methylamine',NULL,'OSHA 40','Aminomethane, Methylamine (anhydrous), Methylamine (aqueous), Monomethylamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 230.
Formula: CH3NH2
RTECS: PF6300000
IDLH: 100 ppm
Exposure limits: NIOSH REL: TWA 10 ppm (12 mg/m3) OSHA PEL: TWA 10 ppm (12 mg/m3)
Measurement methods: OSHA 40
Physical description: Colorless gas with a fish- or ammonia-like odor. [Note: A liquid below 21°F. Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Mercury, strong oxidizers, nitromethane [Note: Corrosive to copper & zinc alloys, aluminum & galvanized surfaces.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs (solution), Ing (solution), Con (solution/liquid) SY: Irrit eyes, skin, resp sys; cough; skin, muc memb burns; derm; conj; liquid: frostbite TO: Eyes, skin, resp sys
First aid: Eye: Irr immed (solution)/Frostbite Skin: Water flush immed (solution)/Frostbite Breath: Resp support Swallow: Medical attention immed (solution)','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','aaa1b91ea7a981dfdb56c62ab743f80a2f1bbeb1c98d6ffc1a3be872ac2651d6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0399-methyl-n-amyl-ketone','Methyl (n-amyl) ketone','September 2007, third printing','Publication 2005-149, PDF page 231',NULL,'110-43-0','Methyl (n-amyl) ketone',NULL,'NIOSH 1301, 2553','Amyl methyl ketone, n-Amyl methyl ketone, 2-Heptanone','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 231.
Formula: CH3CO[CH2]4CH3
RTECS: MJ5075000
IDLH: 800 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (465 mg/m3) OSHA PEL: TWA 100 ppm (465 mg/m3)
Measurement methods: NIOSH 1301, 2553
Physical description: Colorless to white liquid with a banana-like, fruity odor.
Incompatibilities and reactivities: Strong acids, alkalis & oxidizers [Note: Will attack some forms of plastic.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; head; narco, coma; derm TO: Eyes, skin, resp sys, CNS, PNS
First aid: Eye: Irr immed Skin: Soap wash Breath: Fresh air Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','1136d513f122deca862de6b85ecf385ad9fc796694d8cd47efed8006c3107e49',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0400-methyl-bromide','Methyl bromide','September 2007, third printing','Publication 2005-149, PDF page 231',NULL,'74-83-9','Methyl bromide',NULL,'NIOSH 2520 OSHA PV2040','Bromomethane, Monobromomethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 231.
Formula: CH3Br
RTECS: PA4900000
IDLH: Ca [250 ppm]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL†: C 20 ppm (80 mg/m3) [skin]
Measurement methods: NIOSH 2520 OSHA PV2040
Physical description: Colorless gas with a chloroform-like odor at high concentrations. [Note: A liquid below 38°F. Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Aluminum, magnesium, strong oxidizers [Note: Attacks aluminum to form aluminum trimethyl, which is SPONTANEOUSLY flammable.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs (liquid), Con (liquid) SY: Irrit eyes, skin, resp sys; musc weak, inco, vis dist, dizz; nau, vomit, head; mal; hand tremor; convuls; dysp; skin vesic; liquid: frostbite; [carc] TO: Eyes, skin, resp sys, CNS [in animals: lung, kidney & forestomach tumors]
First aid: Eye: Irr immed (liquid) Skin: Water flush immed (liquid) Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','808933ac050c64e0c650de1e1b256bc854179c9b69f9ca8bea978ab080e79b75',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0401-methyl-cellosolve','Methyl Cellosolve®','September 2007, third printing','Publication 2005-149, PDF page 232',NULL,'109-86-4','Methyl Cellosolve®',NULL,'NIOSH 1403 OSHA 53, 79','EGME, Ethylene glycol monomethyl ether, Glycol monomethyl ether, 2-Methoxyethanol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 232.
Formula: CH3OCH2CH2OH
RTECS: KL5775000
IDLH: 200 ppm
Exposure limits: NIOSH REL: TWA 0.1 ppm (0.3 mg/m3) [skin] OSHA PEL: TWA 25 ppm (80 mg/m3) [skin]
Measurement methods: NIOSH 1403 OSHA 53, 79
Physical description: Colorless liquid with a mild, ether-like odor.
Incompatibilities and reactivities: Strong oxidizers, caustics
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose, throat; head, drow, lass; ataxia, tremor; anemic pallor; in animals: repro, terato effects TO: Eyes, resp sys, CNS, blood, kidneys, repro sys, hemato sys
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4115f658681d346f4465f28e3a5e988265b2f310a865312367b48b62630bd0cd',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0402-methyl-cellosolve-acetate','Methyl Cellosolve® acetate','September 2007, third printing','Publication 2005-149, PDF page 232',NULL,'110-49-6','Methyl Cellosolve® acetate',NULL,'NIOSH 1451 OSHA 53, 79','EGMEA, Ethylene glycol monomethyl ether acetate, Glycol monomethyl ether acetate, 2-Methoxyethyl acetate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 232.
Formula: CH3COOCH2CH2OCH3
RTECS: KL5950000
IDLH: 200 ppm
Exposure limits: NIOSH REL: TWA 0.1 ppm (0.5 mg/m3 [skin] OSHA PEL: TWA 25 ppm (120 mg/m3) [skin]
Measurement methods: NIOSH 1451 OSHA 53, 79
Physical description: Colorless liquid with a mild, ether-like odor.
Incompatibilities and reactivities: Nitrates; strong oxidizers, alkalis & acids
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose, throat; kidney, brain damage; in animals: narco; repro, terato effects TO: Eyes, resp sys, kidneys, brain, CNS, PNS, repro sys, hemato sys
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','aaab4970fc1113db4a681cf549a6d50f092c50285e58c655a5ef7cae82f4c545',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0403-methyl-chloride','Methyl chloride','September 2007, third printing','Publication 2005-149, PDF page 233',NULL,'74-87-3','Methyl chloride',NULL,'NIOSH 1001','Chloromethane, Monochloromethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 233.
Formula: CH3Cl
RTECS: PA6300000
IDLH: Ca [2000 ppm]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL†: TWA 100 ppm C 200 ppm 300 ppm (5-minute maximum peak in any 3 hours)
Measurement methods: NIOSH 1001
Physical description: Colorless gas with a faint, sweet odor which is not noticeable at dangerous concentrations. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Chemically-active metals such as potassium, powdered aluminum, zinc, and magnesium; water [Note: Reacts with water (hydrolyzes) to form hydrochloric acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Dizz, nau, vomit; vis dist, stagger, slurred speech, convuls, coma; liver, kidney damage; liquid: frostbite; repro, terato effects; [carc] TO: CNS, liver, kidneys, repro sys [in animals: lung, kidney & forestomach tumors]
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a8da3d659a0ce54db059f5ccd736a0a184f418cd5ed5b06cddbc04ba2512b7d7',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0404-methyl-chloroform','Methyl chloroform','September 2007, third printing','Publication 2005-149, PDF page 233',NULL,'71-55-6','Methyl chloroform',NULL,'NIOSH 1003','Chlorothene; 1,1,1-Trichloroethane; 1,1,1-Trichloroethane (stabilized)','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 233.
Formula: CH3CCl3
RTECS: KJ2975000
IDLH: 700 ppm
Exposure limits: NIOSH REL: C 350 ppm (1900 mg/m3) [15-minute] See Appendix C (Chloroethanes) OSHA PEL†: TWA 350 ppm (1900 mg/m3)
Measurement methods: NIOSH 1003
Physical description: Colorless liquid with a mild, chloroform-like odor.
Incompatibilities and reactivities: Strong caustics; strong oxidizers; chemically-active metals such as zinc, aluminum, magnesium powders, sodium & potassium; water [Note: Reacts slowly with water to form hydrochloric acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin; head, lass, CNS depres, poor equi; derm; card arrhy; liver damage TO: Eyes, skin, CNS, CVS, liver
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e48b272712d37195e609031a09f6ffe31d724c0cf6af79d20c71a173093efaac',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0405-methyl-2-cyanoacrylate','Methyl-2-cyanoacrylate','September 2007, third printing','Publication 2005-149, PDF page 234',NULL,'137-05-3','Methyl-2-cyanoacrylate',NULL,'OSHA 55','Mecrylate, Methyl cyanoacrylate, Methyl α-cyanoacrylate, Methyl ester of 2-cyanoacrylic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 234.
Formula: CH2=C(CN)COOCH3
RTECS: AS7000000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 2 ppm (8 mg/m3) ST 4 ppm (16 mg/m3) OSHA PEL†: none
Measurement methods: OSHA 55
Physical description: Colorless liquid with a characteristic odor.
Incompatibilities and reactivities: Moisture [Note: Contact with moisture causes rapid polymerization.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose; blurred vision, lac; rhinitis TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ade44025982fdc245c8cb304cd793d1d6c6b1981758273e1d749c34b333a312b',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0406-methylcyclohexane','Methylcyclohexane','September 2007, third printing','Publication 2005-149, PDF page 234',NULL,'108-87-2','Methylcyclohexane',NULL,'NIOSH 1500 OSHA 7','Cyclohexylmethane, Hexahydrotoluene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 234.
Formula: CH3C6H11
RTECS: GV6125000
IDLH: 1200 ppm [LEL]
Exposure limits: NIOSH REL: TWA 400 ppm (1600 mg/m3) OSHA PEL†: TWA 500 ppm (2000 mg/m3)
Measurement methods: NIOSH 1500 OSHA 7
Physical description: Colorless liquid with a faint, benzene-like odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; dizz, drow; in animals: narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2e0bcc0fd801fe0ffd5d4fbae31812d7a2592f1631ecf7741d8f0189e2164a2f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0407-methylcyclohexanol','Methylcyclohexanol','September 2007, third printing','Publication 2005-149, PDF page 235',NULL,'25639-42-3','Methylcyclohexanol',NULL,'NIOSH 1404','Hexahydrocresol, Hexahydromethylphenol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 235.
Formula: CH3C6H10OH
RTECS: GW0175000
IDLH: 500 ppm
Exposure limits: NIOSH REL: TWA 50 ppm (235 mg/m3) OSHA PEL†: TWA 100 ppm (470 mg/m3)
Measurement methods: NIOSH 1404
Physical description: Straw-colored liquid with a weak odor like coconut oil.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, upper resp sys; head; in animals: narco; liver, kidney damage TO: Eyes, skin, resp sys, CNS, kidneys, liver
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0f30b1a914eef52a8093b44679fb3e28b1c24ea33d267892b2fd92fcaca957e9',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0408-o-methylcyclohexanone','o-Methylcyclohexanone','September 2007, third printing','Publication 2005-149, PDF page 235',NULL,'583-60-8','o-Methylcyclohexanone',NULL,'NIOSH 2521','2-Methylcyclohexanone','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 235.
Formula: CH3C6H9O
RTECS: GW1750000
IDLH: 600 ppm
Exposure limits: NIOSH REL: TWA 50 ppm (230 mg/m3) [skin] ST 75 ppm (345 mg/m3) OSHA PEL†: TWA 100 ppm (460 mg/m3) [skin]
Measurement methods: NIOSH 2521
Physical description: Colorless liquid with a weak, peppermint-like odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: In animals: irrit eyes, muc memb; narco; derm TO: Skin, resp sys, liver, kidneys, CNS
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6102c42af4abc47f7604eef488aba69594d8fef44c00555b1c263ea1c994c1d7',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0409-methyl-cyclopentadienyl-manganese-tricarbonyl-as-mn','Methyl cyclopentadienyl manganese tricarbonyl (as Mn)','September 2007, third printing','Publication 2005-149, PDF page 236',NULL,'12108-13-3','Methyl cyclopentadienyl manganese tricarbonyl (as Mn)',NULL,'None available','CI-2, Combustion Improver-2, Manganese tricarbonylmethylcyclopentadienyl, 2-Methylcyclopentadienyl manganese tricarbonyl, MMT','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 236.
Formula: CH3C5H4Mn(CO)3
RTECS: OP1450000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.2 mg/m3 [skin] OSHA PEL†: C 5 mg/m3
Measurement methods: None available
Physical description: Yellow to dark-orange liquid with a faint, pleasant odor. [Note: A solid below 36°F.]
Incompatibilities and reactivities: Light (decomposes)
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes; dizz, nau, head; in animals: tremor, severe clonic spasms, lass, slow respiration; liver, kidney inj TO: Eyes, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8117d7c63dc4a4770135f50f45a3b8b04568da6ba1af2ce9e27a05befaf69fa2',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0410-methyl-demeton','Methyl demeton','September 2007, third printing','Publication 2005-149, PDF page 236',NULL,'8022-00-2','Methyl demeton',NULL,'None available','Demeton methyl; O,O-Dimethyl 2-ethylmercaptoethyl thiophosphate; Metasystox®; Methyl mercaptophos; Methyl systox®','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 236.
Formula: C6H15O3PS2
RTECS: TG1760000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.5 mg/m3 [skin] OSHA PEL†: none
Measurement methods: None available
Physical description: Oily, colorless to pale-yellow liquid with an unpleasant odor. [insecticide] [Note: Technical grade consists of 2 isomers: thiono & thiolo.]
Incompatibilities and reactivities: Strong oxidizers, alkalis, water
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; ache eyes, rhin; nau, head, dizz, vomit TO: Eyes, skin, resp sys, CNS, CVS, blood chol
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5ed470468dd807eefa12d0bd0b1119f6de6e690f6bd0226e941e4e8fde72871b',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0411-4-4-methylenebis-2-chloroaniline','4,4''-Methylenebis(2-chloroaniline)','September 2007, third printing','Publication 2005-149, PDF page 237',NULL,'101-14-4','4,4''-Methylenebis(2-chloroaniline)',NULL,'OSHA 24, 71','DACPM; 3,3''-Dichloro-4,4''-diaminodiphenylmethane; MBOCA; 4,4''-Methylenebis(o-chloro aniline); 4,4''-Methylenebis(2-chlorobenzenamine); MOCA','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 237.
Formula: CH2(C6H4ClNH2)2
RTECS: CY1050000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca TWA 0.003 mg/m3 [skin] See Appendix A OSHA PEL†: none
Measurement methods: OSHA 24, 71
Physical description: Tan-colored pellets or flakes with a faint, amine-like odor.
Incompatibilities and reactivities: Chemically-active metals (e.g., potassium, sodium, magnesium, zinc)
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Hema, cyan, nau, methemo, kidney irrit; [carc] TO: Liver, blood, kidneys [in animals: liver, lung & bladder tumors]
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','dc214dff571a4f86255208247937fd9281be5bce81f0793e6118699e9055a29e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0412-methylene-bis-4-cyclohexylisocyanate','Methylene bis(4-cyclohexylisocyanate)','September 2007, third printing','Publication 2005-149, PDF page 237',NULL,'5124-30-1','Methylene bis(4-cyclohexylisocyanate)',NULL,'NIOSH 5525 OSHA PV2092','Dicyclohexylmethane 4,4''-diisocyanate; DMDI; bis(4-Isocyanatocyclohexyl)methane; HMDI; Hydrogenated MDI; Reduced MDI; Saturated MDI','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 237.
Formula: CH2[(C6H10)NCO]2
RTECS: NQ9250000
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.01 ppm (0.11 mg/m3) OSHA PEL†: none
Measurement methods: NIOSH 5525 OSHA PV2092
Physical description: Clear, colorless to light-yellow liquid.
Incompatibilities and reactivities: Water, ethanol, alcohols, amines, bases, acids, organotin catalysts [Note: May slowly polymerize if heated above 122°F.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; skin, resp sens; chest tight, dysp, cough, dry throat, wheez, pulm edema; skin blisters TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a5776a373309dfa6f3f0feae7f1b11fa7739dd4f56b308d156daf5ef406f2937',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0413-methylene-bisphenyl-isocyanate','Methylene bisphenyl isocyanate','September 2007, third printing','Publication 2005-149, PDF page 238',NULL,'101-68-8','Methylene bisphenyl isocyanate',NULL,'NIOSH 5521, 5522, 5525 OSHA 18','4,4''-Diphenylmethane diisocyanate; MDI; Methylene bis(4-phenyl isocyanate); Methylene di-p-phenylene ester of isocyanic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 238.
Formula: CH2(C6H4NCO)2
RTECS: NQ9350000
IDLH: 75 mg/m3
Exposure limits: NIOSH REL: TWA 0.05 mg/m3 (0.005 ppm) C 0.2 mg/m3 (0.020 ppm) [10-minute] OSHA PEL: C 0.2 mg/m3 (0.02 ppm)
Measurement methods: NIOSH 5521, 5522, 5525 OSHA 18
Physical description: White to light-yellow, odorless flakes. [Note: A liquid above 99°F.]
Incompatibilities and reactivities: Strong alkalis, acids, alcohol [Note: Polymerizes at 450°F.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose, throat; resp sens; cough, pulm secretions, chest pain, dysp; asthma TO: Eyes, resp sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a37bb0aad641787572460a276b6b41ea71384e39dd3253064b673d8b4cd77a3c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0414-methylene-chloride','Methylene chloride','September 2007, third printing','Publication 2005-149, PDF page 238',NULL,'75-09-2','Methylene chloride',NULL,'NIOSH 1005, 3800 OSHA 59, 80','Dichloromethane, Methylene dichloride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 238.
Formula: CH2Cl2
RTECS: PA8050000
IDLH: Ca [2300 ppm]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: [1910.1052] TWA 25 ppm ST 125 ppm
Measurement methods: NIOSH 1005, 3800 OSHA 59, 80
Physical description: Colorless liquid with a chloroform-like odor. [Note: A gas above 104°F.]
Incompatibilities and reactivities: Strong oxidizers; caustics; chemically-active metals such as aluminum, magnesium powders, potassium & sodium; concentrated nitric acid
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; lass, drow, dizz; numb, tingle limbs; nau; [carc] TO: Eyes, skin, CVS, CNS [in animals: lung, liver, salivary & mammary gland tumors]
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','cf46eb0d5cf8faaa910ffd2b7d0b2c39c1693bb332bd1449c75e04981cf906e6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0415-4-4-methylenedianiline','4,4''-Methylenedianiline','September 2007, third printing','Publication 2005-149, PDF page 239',NULL,'101-77-9','4,4''-Methylenedianiline',NULL,'NIOSH 5029','4,4''-Diaminodiphenylmethane; para, para''-Diaminodiphenyl-methane; Dianilinomethane; 4,4''-Diphenylmethanediamine; MDA','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 239.
Formula: CH2(C6H4NH2)2
RTECS: BY5425000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: [1910.1050] TWA 0.010 ppm ST 0.100 ppm
Measurement methods: NIOSH 5029
Physical description: Pale-brown, crystalline solid with a faint, amine-like odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes; jaun, hepatitis; myocardial damage; in animals: heart, liver, spleen damage; [carc] TO: Eyes, liver, CVS, spleen [in animals: bladder cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9cf6fa459663e34c0bf9a1fbeb3f1a2976067a1c1ee707006a959b974c6090b5',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0416-methyl-ethyl-ketone-peroxide','Methyl ethyl ketone peroxide','September 2007, third printing','Publication 2005-149, PDF page 239',NULL,'1338-23-4','Methyl ethyl ketone peroxide',NULL,'NIOSH 3508 OSHA 77','2-Butanone peroxide, Ethyl methyl ketone peroxide, MEKP, MEK peroxide, Methyl ethyl ketone hydroperoxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 239.
Formula: C8H16O4
RTECS: EL9450000
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.2 ppm (1.5 mg/m3) OSHA PEL†: none
Measurement methods: NIOSH 3508 OSHA 77
Physical description: Colorless liquid with a characteristic odor. [Note: Explosive decomposition occurs at 230°F.]
Incompatibilities and reactivities: Organic materials, heat, flames, sunlight, trace contaminants [Note: A strong oxidizing agent. Pure MEKP is shock sensitive. Commercial product is diluted with 40% dimethyl phthalate, cyclohexane peroxide, or diallyl phthalate to reduce sensitivity to shock.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; cough, dysp, pulm edema; blurred vision; blisters, scars skin; abdom pain, vomit, diarr; derm; in animals: liver, kidney damage TO: Eyes, skin, resp sys, liver, kidneys
First aid: Eye: Irr immed Skin: Water wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5709a54105a2bb77b01d8ecd2fe382729f7d8d8d7c948842294857e47e4b2c3d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0417-methyl-formate','Methyl formate','September 2007, third printing','Publication 2005-149, PDF page 240',NULL,'107-31-3','Methyl formate',NULL,'NIOSH S291 (II-5) OSHA PV2041','Methyl ester of formic acid, Methyl methanoate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 240.
Formula: HCOOCH3
RTECS: LQ8925000
IDLH: 4500 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (250 mg/m3) ST 150 ppm (375 mg/m3) OSHA PEL†: TWA 100 ppm (250 mg/m3)
Measurement methods: NIOSH S291 (II-5) OSHA PV2041
Physical description: Colorless liquid with a pleasant odor. [Note: A gas above 89°F.]
Incompatibilities and reactivities: Strong oxidizers [Note: Reacts slowly with water to form methanol & formic acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose; chest tight, dysp; vis dist; CNS depres; in animals: pulm edema; narco TO: Eyes, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6ce56ca9a301fa03abafa4e04c419312443216fd645fe62877ea6713ed5b66d2',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0418-5-methyl-3-heptanone','5-Methyl-3-heptanone','September 2007, third printing','Publication 2005-149, PDF page 240',NULL,'541-85-5','5-Methyl-3-heptanone',NULL,'NIOSH 1301, 2553','Amyl ethyl ketone, Ethyl amyl ketone, 3-Methyl-5-heptanone','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 240.
Formula: C2H5COCH2CH(CH3)CH2CH3
RTECS: MJ7350000
IDLH: 100 ppm
Exposure limits: NIOSH REL: TWA 25 ppm (130 mg/m3) OSHA PEL: TWA 25 ppm (130 mg/m3)
Measurement methods: NIOSH 1301, 2553
Physical description: Colorless liquid with a pungent odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; head; narco, coma; derm TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','fb8c3fc895392f0765235151e9cc1773ff5290c922f68c25336b58fe3b63f76c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0419-methyl-hydrazine','Methyl hydrazine','September 2007, third printing','Publication 2005-149, PDF page 241',NULL,'60-34-4','Methyl hydrazine',NULL,'NIOSH 3510','MMH, Monomethylhydrazine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 241.
Formula: CH3NHNH2
RTECS: MV5600000
IDLH: Ca [20 ppm]
Exposure limits: NIOSH REL: Ca C 0.04 ppm (0.08 mg/m3) [2-hr] See Appendix A OSHA PEL: C 0.2 ppm (0.35 mg/m3) [skin]
Measurement methods: NIOSH 3510
Physical description: Fuming, colorless liquid with an ammonia-like odor.
Incompatibilities and reactivities: Oxides of iron; copper; manganese; lead; copper alloys; porous materials such as earth, asbestos, wood & cloth; strong oxidizers such as fluorine & chlorine; nitric acid; hydrogen peroxide
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; vomit, diarr, tremor, ataxia; anoxia, cyan; convuls; [carc] TO: Eyes, skin, resp sys, CNS, liver, blood, CVS [in animals: lung, liver, blood vessel & intestine tumors]
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4530d6af9b9f2e190aee6fd3105b3e8732aaf9e96cf85d50d81b3c4e5ccab431',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0420-methyl-iodide','Methyl iodide','September 2007, third printing','Publication 2005-149, PDF page 241',NULL,'74-88-4','Methyl iodide',NULL,'NIOSH 1014','Iodomethane, Monoiodomethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 241.
Formula: CH3I
RTECS: PA9450000
IDLH: Ca [100 ppm]
Exposure limits: NIOSH REL: Ca TWA 2 ppm (10 mg/m3) [skin] See Appendix A OSHA PEL: TWA 5 ppm (28 mg/m3) [skin]
Measurement methods: NIOSH 1014
Physical description: Colorless liquid with a pungent, ether-like odor. [Note: Turns yellow, red, or brown on exposure to light & moisture.]
Incompatibilities and reactivities: Strong oxidizers [Note: Decomposes at 518°F.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; nau, vomit; dizz, ataxia; slurred speech, drow; derm; [carc] TO: Eyes, skin, resp sys, CNS [in animals: lung, kidney & forestomach tumors]
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','69ffb0f0f44d20aa0255028c56360fc365e4df16bf3a15457113401fc1b801bc',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0421-methyl-isoamyl-ketone','Methyl isoamyl ketone','September 2007, third printing','Publication 2005-149, PDF page 242',NULL,'110-12-3','Methyl isoamyl ketone',NULL,'OSHA PV2042','Isoamyl methyl ketone, Isopentyl methyl ketone, 2-Methyl-5-hexanone, 5-Methyl-2-hexanone, MIAK','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 242.
Formula: CH3COCH2CH2CH(CH3)2
RTECS: MP3850000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 50 ppm (240 mg/m3) OSHA PEL†: TWA 100 ppm (475 mg/m3)
Measurement methods: OSHA PV2042
Physical description: Colorless, clear liquid with a pleasant, fruity odor.
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; head, narco, coma; derm; in animals: liver, kidney damage TO: Eyes, skin, resp sys, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Soap flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5b299440e8f6a06b1ff078f62ae41ce72d4e0ae0ed43a7238e23b0e68ed26909',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0422-methyl-isobutyl-carbinol','Methyl isobutyl carbinol','September 2007, third printing','Publication 2005-149, PDF page 242',NULL,'108-11-2','Methyl isobutyl carbinol',NULL,'NIOSH 1402, 1405 OSHA 7','Isobutylmethylcarbinol, Methyl amyl alcohol, 4-Methyl-2-pentanol, MIBC','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 242.
Formula: (CH3)2CHCH2CH(OH)CH3
RTECS: SA7350000
IDLH: 400 ppm
Exposure limits: NIOSH REL: TWA 25 ppm (100 mg/m3) ST 40 ppm (165 mg/m3) [skin] OSHA PEL†: TWA 25 ppm (100 mg/m3) [skin]
Measurement methods: NIOSH 1402, 1405 OSHA 7
Physical description: Colorless liquid with a mild odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; head, drow; derm; in animals: narco TO: Eyes, skin, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','801190c95ade76c90d4884a86a1b16d8ed0b0e1ec1a74ff98eed72cfc309f534',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0423-methyl-isocyanate','Methyl isocyanate','September 2007, third printing','Publication 2005-149, PDF page 243',NULL,'624-83-9','Methyl isocyanate',NULL,'OSHA 54','Methyl ester of isocyanic acid, MIC','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 243.
Formula: CH3NCO
RTECS: NQ9450000
IDLH: 3 ppm
Exposure limits: NIOSH REL: TWA 0.02 ppm (0.05 mg/m3) [skin] OSHA PEL: TWA 0.02 ppm (0.05 mg/m3) [skin]
Measurement methods: OSHA 54
Physical description: Colorless liquid with a sharp, pungent odor.
Incompatibilities and reactivities: Water, oxidizers, acids, alkalis, amines, iron, tin, copper [Note: Usually contains inhibitors to prevent polymerization.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; resp sens, cough, pulm secretions, chest pain, dysp; asthma; eye, skin damage; in animals: pulm edema TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','347904490f0b1512b035ac81aabeadc74d1316fdba08701bfe69dee58bb6c963',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0424-methyl-isopropyl-ketone','Methyl isopropyl ketone','September 2007, third printing','Publication 2005-149, PDF page 243',NULL,'563-80-4','Methyl isopropyl ketone',NULL,'None available','2-Acetyl propane, Isopropyl methyl ketone, 3-Methyl-2-butanone, 3-Methyl butan-2-one, MIPK','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 243.
Formula: CH3COCH(CH3)2
RTECS: EL9100000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 200 ppm (705 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless liquid with an acetone-like odor.
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb, resp sys; cough TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f737156176dea0c1e849dfb8a0c71363a135dcd721965805e1b3fc43d7873a54',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0425-methyl-mercaptan','Methyl mercaptan','September 2007, third printing','Publication 2005-149, PDF page 244',NULL,'74-93-1','Methyl mercaptan',NULL,'NIOSH 2542 OSHA 26','Mercaptomethane, Methanethiol, Methyl sulfhydrate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 244.
Formula: CH3SH
RTECS: PB4375000
IDLH: 150 ppm
Exposure limits: NIOSH REL: C 0.5 ppm (1 mg/m3) [15-minute] OSHA PEL†: C 10 ppm (20 mg/m3)
Measurement methods: NIOSH 2542 OSHA 26
Physical description: Colorless gas with a disagreeable odor like garlic or rotten cabbage. [Note: A liquid below 43°F. Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Strong oxidizers, bleaches, copper, aluminum, nickel-copper alloys
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Irrit eyes, skin, resp sys; narco; cyan; convuls; liquid: frostbite TO: Eyes, skin, resp sys, CNS, blood
First aid: Eye: Irr immed (liquid)/Frostbite Skin: Water flush immed (liquid)/Frostbite Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c045eb679bd9b317a46dd4137edc5f624071be6441fd293d13d381b463a663e1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0426-methyl-methacrylate','Methyl methacrylate','September 2007, third printing','Publication 2005-149, PDF page 244',NULL,'80-62-6','Methyl methacrylate',NULL,'NIOSH 2537 OSHA 94','Methacrylate monomer, Methyl ester of methacrylic acid, Methyl-2-methyl-2-propenoate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 244.
Formula: CH2=C(CH3)COOCH3
RTECS: OZ5075000
IDLH: 1000 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (410 mg/m3) OSHA PEL: TWA 100 ppm (410 mg/m3)
Measurement methods: NIOSH 2537 OSHA 94
Physical description: Colorless liquid with an acrid, fruity odor.
Incompatibilities and reactivities: Nitrates, oxidizers, peroxides, strong alkalis, moisture [Note: May polymerize if subjected to heat, oxidizers, or ultraviolet light. Usually contains an inhibitor such as hydroquinone.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; derm TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed 214','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c1734c5504d865497661a3534062a7f41131d4e5e5e068880cb61f598b806cc8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0427-methyl-parathion','Methyl parathion','September 2007, third printing','Publication 2005-149, PDF page 245',NULL,'298-00-0','Methyl parathion',NULL,'NIOSH 5600 OSHA PV2112','Azophos®; O,O-Dimethyl-O-p-nitrophenylphosphorothioate; Parathion methyl','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 245.
Formula: (CH3O)2P(S)OC6H4NO2
RTECS: TG0175000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.2 mg/m3 [skin] OSHA PEL†: none
Measurement methods: NIOSH 5600 OSHA PV2112
Physical description: White to tan, crystalline solid or powder with a pungent, garlic- like odor. [pesticide] [Note: The commercial product in xylene is a tan liquid.]
Incompatibilities and reactivities: Strong oxidizers, water [Note: Explosive risk when heated above 122°F.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; nau, vomit, abdom cramps, diarr, salv; head, dizz, lass; rhin, chest tight; blurred vision, miosis; card irreg; musc fasc; dysp TO: Eyes, skin, resp sys, CNS, CVS, blood chol
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed M','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','cfcaf1efcd95d6a13b0ec1ed81cfc75e4f7003ffb7e2c90e9327319a7b038372',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0428-methyl-silicate','Methyl silicate','September 2007, third printing','Publication 2005-149, PDF page 245',NULL,'681-84-5','Methyl silicate',NULL,'None available','Methyl orthosilicate, Tetramethoxysilane, Tetramethyl ester of silicic acid, Tetramethyl silicate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 245.
Formula: (CH3O)4Si
RTECS: VV9800000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1 ppm (6 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Clear, colorless liquid. [Note: A solid below 28°F.]
Incompatibilities and reactivities: Oxidizers; hexafluorides of rhenium, molybdenum & tungsten
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, corn damage (following even short-term exposure to the vapor); lung, kidney inj; pulm edema TO: Eyes, resp sys, kidneys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed 215','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','888a916e4147bbaa833cbf4e218ec8b2cffd2f5d8fa43b7b49ba47728a1ca756',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0429-methyl-styrene','α-Methyl styrene','September 2007, third printing','Publication 2005-149, PDF page 246',NULL,'98-83-9','α-Methyl styrene',NULL,'NIOSH 1501 OSHA 7','AMS, Isopropenyl benzene, 1-Methyl-1-phenylethylene, 2-Phenyl propylene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 246.
Formula: C6H5C(CH3)=CH2
RTECS: WL5075300
IDLH: 700 ppm
Exposure limits: NIOSH REL: TWA 50 ppm (240 mg/m3) ST 100 ppm (485 mg/m3) OSHA PEL†: C 100 ppm (480 mg/m3)
Measurement methods: NIOSH 1501 OSHA 7
Physical description: Colorless liquid with a characteristic odor.
Incompatibilities and reactivities: Oxidizers, peroxides, halogens, catalysts for vinyl or ionic polymers; aluminum, iron chloride, copper [Note: Usually contains an inhibitor such as tert-butyl catechol.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; drow; derm TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d73b08a8d563dd34eb2997bc39ac5c1037ec4277f23ee34d80a8ec49b0a0c180',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0430-metribuzin','Metribuzin','September 2007, third printing','Publication 2005-149, PDF page 246',NULL,'21087-64-9','Metribuzin',NULL,'OSHA PV2044','4-Amino-6-(1,1-dimethylethyl)-3-(methylthio)-1,2,4-triazin-5(4H)-one','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 246.
Formula: C8H14N4OS
RTECS: XZ2990000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL†: none
Measurement methods: OSHA PV2044
Physical description: Colorless, crystalline solid. [herbicide]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: CNS depres; thyroid, liver enzyme changes TO: CNS, thyroid, liver
First aid: Eye: Irr immed Skin: Soap wash Breath: Fresh air Swallow: Medical attention immed 216','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','84b11f85c5bff1a6ed001707c46e3e013554a90fe100e6e1dde3198e80f5e0a3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0431-mica-containing-less-than-1-quartz','Mica (containing less than 1% quartz)','September 2007, third printing','Publication 2005-149, PDF page 247',NULL,'12001-26-2','Mica (containing less than 1% quartz)',NULL,'NIOSH 0600','Biotite, Lepidolite, Margarite, Muscovite, Phlogopite, Roscoelite, Zimmwaldite','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 247.
RTECS: VV8760000
IDLH: 1500 mg/m3
Exposure limits: NIOSH REL: TWA 3 mg/m3 (resp) OSHA PEL†: TWA 20 mppcf
Measurement methods: NIOSH 0600
Physical description: Colorless, odorless flakes or sheets of hydrous silicates.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes; pneumoconiosis, cough, dysp; lass; low-wgt TO: Resp sys
First aid: Eye: Irr immed Breath: Fresh air M','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','97e46b56962dedc86a98767c7b729499e94625af685dd0a4d4239661a1b2efb4',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0432-mineral-wool-fiber','Mineral wool fiber','September 2007, third printing','Publication 2005-149, PDF page 247',NULL,NULL,'Mineral wool fiber',NULL,'NIOSH 0500, 7400','Manmade mineral fibers, Rock wool, Slag wool, Synthetic vitreous fibers [Note: Produced by blowing steam or air through molten rock (rock wool) or various furnace slags that are by-products of metal smelting or refining processes (slag wool).]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 247.
RTECS: PY8070000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 3 fibers/cm3 (fibers ≤ 3.5 μm diameter & ≥ 10 μm in length) TWA 5 mg/m3 (total) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 7400
Physical description: Typically, a mineral “wool” with diameters >0.5 μm & >1.5 μm in length.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, resp sys; dysp TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Breath: Fresh air 217','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4da27600ad75ee332f073a3798842721f02553b261a013d4e8a985a5d163961e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0433-molybdenum','Molybdenum','September 2007, third printing','Publication 2005-149, PDF page 248',NULL,'7439-98-7','Molybdenum',NULL,'NIOSH 7300, 7301, 7303, 9102 OSHA ID121, ID125G','Molybdenum metal','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 248.
Formula: Mo
RTECS: QA4680000
IDLH: 5000 mg/m3 (as Mo)
Exposure limits: NIOSH REL*: See Appendix D OSHA PEL*†: TWA 15 mg/m3 [*Note: The REL and PEL also apply to other insoluble molybdenum compounds (as Mo).]
Measurement methods: NIOSH 7300, 7301, 7303, 9102 OSHA ID121, ID125G
Physical description: Dark gray or black powder with a metallic luster.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: irrit eyes, nose, throat; anor, diarr, low-wgt; listlessness; liver, kidney damage TO: Eyes, resp sys, liver, kidneys
First aid: Eye: Irr immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','93ae597d60f281b052e20b282fa545f8b8c02062466362a3fb3c1052b3c43c92',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0434-molybdenum-soluble-compounds-as-mo','Molybdenum (soluble compounds, as Mo)','September 2007, third printing','Publication 2005-149, PDF page 248',NULL,NULL,'Molybdenum (soluble compounds, as Mo)',NULL,'NIOSH 7300, 7301, 7303, 9102 OSHA ID121, ID125G','Synonyms vary depending upon the specific soluble molybdenum compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 248.
IDLH: 1000 mg/m3 (as Mo)
Exposure limits: NIOSH REL: See Appendix D OSHA PEL: TWA 5 mg/m3
Measurement methods: NIOSH 7300, 7301, 7303, 9102 OSHA ID121, ID125G
Physical description: Appearance and odor vary depending upon the specific soluble molybdenum compound.
Incompatibilities and reactivities: Varies
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: irrit eyes, nose, throat; anor; inco; dysp; anemia TO: Eyes, resp sys, kidneys, blood
First aid: Eye: Irr immed Skin: Water flush Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c29691fef2db7f71393d34c0f8db2698140dd960d4c929e6c99eb2de72a0ddb5',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0435-monocrotophos','Monocrotophos','September 2007, third printing','Publication 2005-149, PDF page 249',NULL,'6923-22-4','Monocrotophos',NULL,'NIOSH 5600 OSHA PV2045','Azodrin®, 3-Hydroxy-N-methylcrotonamide dimethylphosphate, Monocron','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 249.
Formula: C7H14NO5P
RTECS: TC4375000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.25 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 5600 OSHA PV2045
Physical description: Colorless to reddish-brown solid with a mild, ester odor. [insecticide]
Incompatibilities and reactivities: Metals, low molecular weight alcohols & glycols [Note: Corrosive to black iron, drum steel, stainless steel 304 & brass. Should be stored at 70-80°F.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, miosis, blurred vision; dizz, convuls; dysp; salv, abdom cramps, nau, diarr, vomit; in animals: possible terato effects TO: Eyes, resp sys, CNS, CVS, blood chol, repro sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b67ef75b48de06432aae68ca137b06572670c7e804a8f1bdac78df933c190d9a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0436-monomethyl-aniline','Monomethyl aniline','September 2007, third printing','Publication 2005-149, PDF page 249',NULL,'100-61-8','Monomethyl aniline',NULL,'NIOSH 3511','MA, (Methylamino)benzene, N-Methyl aniline, Methylphenylamine, N-Phenylmethylamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 249.
Formula: C6H5NHCH3
RTECS: BY4550000
IDLH: 100 ppm
Exposure limits: NIOSH REL: TWA 0.5 ppm (2 mg/m3) [skin] OSHA PEL†: TWA 2 ppm (9 mg/m3) [skin]
Measurement methods: NIOSH 3511
Physical description: Yellow to light-brown liquid with a weak, ammonia-like odor.
Incompatibilities and reactivities: Strong acids, strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Lass, dizz, head; dysp, cyan; methemo; pulm edema; liver, kidney damage TO: Resp sys, liver, kidneys, blood, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5002026f10723068eee69eb5fc1e6db02548498be58eef2a360c141ad3bf7852',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0437-morpholine','Morpholine','September 2007, third printing','Publication 2005-149, PDF page 250',NULL,'110-91-8','Morpholine',NULL,'NIOSH S150 (II-3)','Diethylene imidoxide; Diethylene oximide; Tetrahydro-1,4-oxazine; Tetrahydro-p-oxazine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 250.
Formula: C4H9ON
RTECS: QD6475000
IDLH: 1400 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 20 ppm (70 mg/m3) [skin] ST 30 ppm (105 mg/m3) OSHA PEL†: TWA 20 ppm (70 mg/m3) [skin]
Measurement methods: NIOSH S150 (II-3)
Physical description: Colorless liquid with a weak, ammonia- or fish-like odor. [Note: A solid below 23°F.]
Incompatibilities and reactivities: Strong acids, strong oxidizers, metals, nitro compounds [Note: Corrosive to metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, resp sys; vis dist; cough; in animals: liver, kidney damage TO: Eyes, skin, resp sys, liver, kidneys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9262329bd4a973715ea401a221ffb9188c4590930efd113367d9755353d49765',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0438-naphtha-coal-tar','Naphtha (coal tar)','September 2007, third printing','Publication 2005-149, PDF page 250',NULL,'8030-30-6','Naphtha (coal tar)',NULL,'NIOSH 1550','Crude solvent coal tar naphtha, High solvent naphtha, Naphtha','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 250.
RTECS: DE3030000
IDLH: 1000 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 100 ppm (400 mg/m3) OSHA PEL: TWA 100 ppm (400 mg/m3)
Measurement methods: NIOSH 1550
Physical description: Reddish-brown, mobile liquid with an aromatic odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose; dizz, drow; derm; in animals: liver, kidney damage TO: Eyes, skin, resp sys, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3b92c11a3de8aae3222db229b7d53d5c1d932b37491cb49df4de4c6ae202008c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0439-naphthalene','Naphthalene','September 2007, third printing','Publication 2005-149, PDF page 251',NULL,'91-20-3','Naphthalene',NULL,'NIOSH 1501 OSHA 35','Naphthalin, Tar camphor, White tar','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 251.
Formula: C10H8
RTECS: QJ0525000
IDLH: 250 ppm
Exposure limits: NIOSH REL: TWA 10 ppm (50 mg/m3) ST 15 ppm (75 mg/m3) OSHA PEL†: TWA 10 ppm (50 mg/m3)
Measurement methods: NIOSH 1501 OSHA 35
Physical description: Colorless to brown solid with an odor of mothballs. [Note: Shipped as a molten solid.]
Incompatibilities and reactivities: Strong oxidizers, chromic anhydride
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes; head, conf, excitement, mal; nau, vomit, abdom pain; irrit bladder; profuse sweat; jaun; hema, renal shutdown; derm, optical neuritis, corn damage TO: Eyes, skin, blood, liver, kidneys, CNS
First aid: Eye: Irr immed Skin: Molten flush immed/sol-liq soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','58484d8296c55cc6e659e8c01acbc35005dfb76fd102cd9ab99c0c2e7811558f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0440-naphthalene-diisocyanate','Naphthalene diisocyanate','September 2007, third printing','Publication 2005-149, PDF page 251',NULL,'3173-72-6','Naphthalene diisocyanate',NULL,'NIOSH 5525 OSHA PV2046','1,5-Diisocyanatonaphthalene; 1,5-Naphthalene diisocyanate; 1,5-Naphthalene ester of isocyanic acid; NDI','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 251.
Formula: C10H6(NCO)2
RTECS: NQ9600000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.040 mg/m3 (0.005 ppm) C 0.170 mg/m3 (0.020 ppm) [10-minute] OSHA PEL: none
Measurement methods: NIOSH 5525 OSHA PV2046
Physical description: White to light-yellow, crystalline flakes.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose, throat; resp sens, cough, pulm secretions, chest pain, dysp; asthma TO: Eyes, resp sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2489c39e262db89b2f9733f9e62e98841ffc667963f98248d14fdf9a3117eb72',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0441-naphthylamine','α-Naphthylamine','September 2007, third printing','Publication 2005-149, PDF page 252',NULL,'134-32-7','α-Naphthylamine',NULL,'NIOSH 5518 OSHA 93','1-Aminonaphthalene, 1-Naphthylamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 252.
Formula: C10H7NH2
RTECS: QM1400000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: [1910.1004] See Appendix B
Measurement methods: NIOSH 5518 OSHA 93
Physical description: Colorless crystals with an ammonia-like odor. [Note: Darkens in air to a reddish-purple color.]
Incompatibilities and reactivities: Oxidizes in air
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Derm; hemorrhagic cystitis; dysp, ataxia, methemo; hema; dysuria; [carc] TO: Bladder, skin [bladder cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0ea75188762b5461653d0fd2ca25078c19122986d7655dd1fc72854fbf41813f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0442-naphthylamine','β-Naphthylamine','September 2007, third printing','Publication 2005-149, PDF page 252',NULL,'91-59-8','β-Naphthylamine',NULL,'NIOSH 5518 OSHA 93','2-Aminonaphthalene, 2-Naphthylamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 252.
Formula: C10H7NH2
RTECS: QM2100000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: [1910.1009] See Appendix B
Measurement methods: NIOSH 5518 OSHA 93
Physical description: Odorless, white to red crystals with a faint, aromatic odor. [Note: Darkens in air to a reddish-purple color.]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Derm; hemorrhagic cystitis; dysp; ataxia; methemo, hema; dysuria; [carc] TO: Bladder, skin [bladder cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','257fcf8c87f746cc6c377e18506dd884d65b333f7ff44937c480300f3468b86d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0443-niax-catalyst-esn','Niax® Catalyst ESN','September 2007, third printing','Publication 2005-149, PDF page 253',NULL,'62765-93-9','Niax® Catalyst ESN',NULL,'None available','None [Note: A mixture of 95% dimethylaminopropionitrile & 5% bis(2-dimethylamino)ethyl ether.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 253.
RTECS: QR3900000
IDLH: N.D.
Exposure limits: NIOSH REL: See Appendix C OSHA PEL: See Appendix C
Measurement methods: None available
Physical description: A liquid mixture. [Note: Used in the past as a catalyst in the manufacture of flexible polyurethane foams.]
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; urinary dist; neurological disorders; pins & needles in hands & feet; musc weak, lass, nau, vomit; decr nerve conduction in lower legs TO: Eyes, skin, urinary tract, PNS
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6d0299e4824af9bff7370f44e65f010829ceb7a19d7868d68a9e52a81cf4d520',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0444-nickel-carbonyl','Nickel carbonyl','September 2007, third printing','Publication 2005-149, PDF page 253',NULL,'13463-39-3','Nickel carbonyl',NULL,'NIOSH 6007','Nickel tetracarbonyl, Tetracarbonyl nickel','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 253.
Formula: Ni(CO)4
RTECS: QR6300000
IDLH: Ca [2 ppm]
Exposure limits: NIOSH REL: Ca TWA 0.001 ppm (0.007 mg/m3) See Appendix A OSHA PEL: TWA 0.001 ppm (0.007 mg/m3)
Measurement methods: NIOSH 6007
Physical description: Colorless to yellow liquid with a musty odor. [Note: A gas above 110°F.]
Incompatibilities and reactivities: Nitric acid, bromine, chlorine & other oxidizers; flammable materials
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Abs, Con SY: Head, dizz; nau, vomit, epigastric pain; substernal pain; cough, hyperpnea; cyan; lass; leucyt, pneu; delirium, convuls; [carc]; in animals: repro, terato effects TO: Lungs, paranasal sinus, CNS, repro sys [lung & nasal cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c28b9f30927601c33a6975e1ca4128e3148f2986d82be09e1eb4d247ef97c01b',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0445-nickel-metal-and-other-compounds-as-ni','Nickel metal and other compounds (as Ni)','September 2007, third printing','Publication 2005-149, PDF page 254',NULL,'7440-02-0','Nickel metal and other compounds (as Ni)',NULL,'NIOSH 7300, 7301, 7303, 9102 OSHA ID121, ID125G','Nickel metal: Elemental nickel, Nickel catalyst Synonyms of other nickel compounds vary depending upon the specific compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 254.
Formula: Ni (metal)
RTECS: QR5950000
IDLH: Ca [10 mg/m3 (as Ni)]
Exposure limits: NIOSH REL*: Ca TWA 0.015 mg/m3 See Appendix A OSHA PEL*†: TWA 1 mg/m3 [*Note: The REL and PEL do not apply to Nickel carbonyl.]
Measurement methods: NIOSH 7300, 7301, 7303, 9102 OSHA ID121, ID125G
Physical description: Metal: Lustrous, silvery, odorless solid.
Incompatibilities and reactivities: Strong acids, sulfur, selenium, wood & other combustibles, nickel nitrate
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Sens derm, allergic asthma, pneu; [carc] TO: Nasal cavities, lungs, skin [lung and nasal cancer]
First aid: Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','73bc5288e8a815851a8e54823de58c129f37b9d5d260c334ebf9995d1204fc66',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0446-nicotine','Nicotine','September 2007, third printing','Publication 2005-149, PDF page 254',NULL,'54-11-5','Nicotine',NULL,'NIOSH 2544, 2551','3-(1-Methyl-2-pyrrolidyl)pyridine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 254.
Formula: C5H4NC4H7NCH3
RTECS: QS5250000
IDLH: 5 mg/m3
Exposure limits: NIOSH REL: TWA 0.5 mg/m3 [skin] OSHA PEL: TWA 0.5 mg/m3 [skin]
Measurement methods: NIOSH 2544, 2551
Physical description: Pale-yellow to dark-brown liquid with a fish-like odor when warm. [insecticide]
Incompatibilities and reactivities: Strong oxidizers, strong acids
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Nau, salv, abdom pain, vomit, diarr; head, dizz, hearing, vis dist; conf, lass, inco; card arrhy; convuls, dysp; in animals: terato effects TO: CNS, CVS, lungs, GI tract, repro sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','01451577b2f691242a0c09285d93596d601ea88dd16c4a6860523f11664e7895',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0447-nitric-acid','Nitric acid','September 2007, third printing','Publication 2005-149, PDF page 255',NULL,'7697-37-2','Nitric acid',NULL,'NIOSH 7903 OSHA ID165SG','Aqua fortis, Engravers acid, Hydrogen nitrate, Red fuming nitric acid (RFNA), White fuming nitric acid (WFNA)','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 255.
Formula: HNO3
RTECS: QU5775000
IDLH: 25 ppm
Exposure limits: NIOSH REL: TWA 2 ppm (5 mg/m3) ST 4 ppm (10 mg/m3) OSHA PEL†: TWA 2 ppm (5 mg/m3)
Measurement methods: NIOSH 7903 OSHA ID165SG
Physical description: Colorless, yellow, or red, fuming liquid with an acrid, suffocating odor. [Note: Often used in an aqueous solution. Fuming nitric acid is concentrated nitric acid that contains dissolved nitrogen dioxide.]
Incompatibilities and reactivities: Combustible materials, metallic powders, hydrogen sulfide, carbides, alcohols [Note: Reacts with water to produce heat. Corrosive to metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; delayed pulm edema, pneu, bron; dental erosion TO: Eyes, skin, resp sys, teeth
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d1fa6c181e3edd72d60c57dbf667d9a62d609924707a8848729f5f239f4dd839',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0448-nitric-oxide','Nitric oxide','September 2007, third printing','Publication 2005-149, PDF page 255',NULL,'10102-43-9','Nitric oxide',NULL,'NIOSH 6014 OSHA ID190','Mononitrogen monoxide, Nitrogen monoxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 255.
Formula: NO
RTECS: QX0525000
IDLH: 100 ppm
Exposure limits: NIOSH REL: TWA 25 ppm (30 mg/m3) OSHA PEL: TWA 25 ppm (30 mg/m3)
Measurement methods: NIOSH 6014 OSHA ID190
Physical description: Colorless gas. [Note: Shipped as a nonliquefied compressed gas.]
Incompatibilities and reactivities: Fluorine, combustible materials, ozone, NH3, chlorinated hydrocarbons, metals, carbon disulfide [Note: Reacts with water to form nitric acid. Rapidly converted in air to nitrogen dioxide.]
Exposure routes, symptoms, and target organs: ER: Inh SY: Irrit eyes, wet skin, nose, throat; drow, uncon; methemo TO: Eyes, skin, resp sys, blood, CNS
First aid: Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5d3ffcf8c1d35d32037e0f715391dfe5f0b2eb2083ca8c3dd6be813df4ea82d5',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0449-p-nitroaniline','p-Nitroaniline','September 2007, third printing','Publication 2005-149, PDF page 256',NULL,'100-01-6','p-Nitroaniline',NULL,'NIOSH 5033','para-Aminonitrobenzene, 4-Nitroaniline, 4-Nitrobenzenamine, p-Nitrophenylamine, PNA','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 256.
Formula: NO2C6H4NH2
RTECS: BY7000000
IDLH: 300 mg/m3
Exposure limits: NIOSH REL: TWA 3 mg/m3 [skin] OSHA PEL†: TWA 6 mg/m3 (1 ppm) [skin]
Measurement methods: NIOSH 5033
Physical description: Bright yellow, crystalline powder with a slight ammonia-like odor.
Incompatibilities and reactivities: Strong oxidizers, strong reducers [Note: May result in spontaneous heating of organic materials in the presence of moisture.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit nose, throat; cyan, ataxia; tacar, tachypnea; dysp; irrity; vomit, diarr; convuls; resp arrest; anemia; methemo; jaundice TO: Resp sys, blood, heart, liver
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bf24c57e18102c77204931923af6abc40f7705f4878e569cedbd3488eced42d8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0450-nitrobenzene','Nitrobenzene','September 2007, third printing','Publication 2005-149, PDF page 256',NULL,'98-95-3','Nitrobenzene',NULL,'NIOSH 2005, 2017','Essence of mirbane, Nitrobenzol, Oil of mirbane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 256.
Formula: C6H5NO2
RTECS: DA6475000
IDLH: 200 ppm
Exposure limits: NIOSH REL: TWA 1 ppm (5 mg/m3) [skin] OSHA PEL: TWA 1 ppm (5 mg/m3) [skin]
Measurement methods: NIOSH 2005, 2017
Physical description: Yellow, oily liquid with a pungent odor like paste shoe polish. [Note: A solid below 42°F.]
Incompatibilities and reactivities: Concentrated nitric acid, nitrogen tetroxide, caustics, phosphorus pentachloride, chemically-active metals such as tin or zinc
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; anoxia; derm; anemia; methemo; in animals: liver, kidney damage; testicular effects TO: Eyes, skin, blood, liver, kidneys, CVS, repro sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2defbaf60a15759884690662d9ab6714097ed650188505cf1920e8ac503f9b39',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0451-4-nitrobiphenyl','4-Nitrobiphenyl','September 2007, third printing','Publication 2005-149, PDF page 257',NULL,'92-93-3','4-Nitrobiphenyl',NULL,'NIOSH P&CAM273 (II-4) OSHA PV2082','p-Nitrobiphenyl, p-Nitrodiphenyl, 4-Nitrodiphenyl, p-Phenylnitrobenzene, 4-Phenylnitrobenzene, PNB','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 257.
Formula: C6H5C6H4NO2
RTECS: DV5600000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: [1910.1003] See Appendix B
Measurement methods: NIOSH P&CAM273 (II-4) OSHA PV2082
Physical description: White to yellow, needle-like, crystalline solid with a sweetish odor.
Incompatibilities and reactivities: Strong reducers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Head, drow, dizz; dysp; ataxia, lass; methemo; urinary burning; acute hemorrhagic cystitis; [carc] TO: Bladder, blood [in animals: bladder tumors]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','56b7130e431145f3766dc385a4f31a15e6acceb1f3b44379346f72a86e5b6842',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0452-p-nitrochlorobenzene','p-Nitrochlorobenzene','September 2007, third printing','Publication 2005-149, PDF page 257',NULL,'100-00-5','p-Nitrochlorobenzene',NULL,'NIOSH 2005','p-Chloronitrobenzene, 4-Chloronitrobenzene, 1-Chloro-4-nitrobenzene, 4-Nitrochlorobenzene, PCNB, PNCB','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 257.
Formula: ClC6H4NO2
RTECS: CZ1050000
IDLH: Ca [100 mg/m3]
Exposure limits: NIOSH REL: Ca See Appendix A [skin] OSHA PEL: TWA 1 mg/m3 [skin]
Measurement methods: NIOSH 2005
Physical description: Yellow, crystalline solid with a sweet odor.
Incompatibilities and reactivities: Strong oxidizers, alkalis
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Anoxia; unpleasant taste; anemia; methemo; in animals: hema; spleen, kidney, bone marrow changes; repro effects; [carc] TO: Blood, liver, kidneys, CVS, spleen, bone marrow, repro sys [in animals: vascular & liver tumors]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5a20dee107768510345b49c941ce4caf736f57f113c296c65bc19bde1082708e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0453-nitroethane','Nitroethane','September 2007, third printing','Publication 2005-149, PDF page 258',NULL,'79-24-3','Nitroethane',NULL,'NIOSH 2526','Nitroetan','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 258.
Formula: CH3CH2NO2
RTECS: KI5600000
IDLH: 1000 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (310 mg/m3) OSHA PEL: TWA 100 ppm (310 mg/m3)
Measurement methods: NIOSH 2526
Physical description: Colorless, oily liquid with a mild, fruity odor.
Incompatibilities and reactivities: Amines; strong acids, alkalis & oxidizers; hydrocarbons; combustibles; metal oxides
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Derm; in animals: lac; dysp, pulm rales, edema; liver, kidney inj; narco TO: Skin, resp sys, CNS, kidneys, liver
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e0e35bd3af12ed2f6341bac824b68479f77843a2a4c20fb50acf5114c899109f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0454-nitrogen-dioxide','Nitrogen dioxide','September 2007, third printing','Publication 2005-149, PDF page 258',NULL,'10102-44-0','Nitrogen dioxide',NULL,'NIOSH 6014 OSHA ID182','Dinitrogen tetroxide (N2O4), Nitrogen peroxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 258.
Formula: NO2
RTECS: QW9800000
IDLH: 20 ppm
Exposure limits: NIOSH REL: ST 1 ppm (1.8 mg/m3) OSHA PEL†: C 5 ppm (9 mg/m3)
Measurement methods: NIOSH 6014 OSHA ID182
Physical description: Yellowish-brown liquid or reddish-brown gas (above 70°F) with a pungent, acrid odor. [Note: In solid form (below 15°F) it is found structurally as N2O4.]
Incompatibilities and reactivities: Combustible material, water, chlorinated hydrocarbons, carbon disulfide, ammonia [Note: Reacts with water to form nitric acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose, throat; cough, mucoid frothy sputum, decr pulm func, chronic bron, dysp; chest pain; pulm edema, cyan, tachypnea, tacar TO: Eyes, resp sys, CVS
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','981a4d788f64c5826adcf13d64b043739f1662e5a6a5eff4392456b3a7c30836',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0455-nitrogen-trifluoride','Nitrogen trifluoride','September 2007, third printing','Publication 2005-149, PDF page 259',NULL,'7783-54-2','Nitrogen trifluoride',NULL,'None available','Nitrogen fluoride, Trifluoramine, Trifluorammonia','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 259.
Formula: NF3
RTECS: QX1925000
IDLH: 1000 ppm
Exposure limits: NIOSH REL: TWA 10 ppm (29 mg/m3) OSHA PEL: TWA 10 ppm (29 mg/m3)
Measurement methods: None available
Physical description: Colorless gas with a moldy odor. [Note: Shipped as a nonliquefied compressed gas.]
Incompatibilities and reactivities: Water, oil, grease, oxidizable materials, ammonia, carbon monoxide, methane, hydrogen, hydrogen sulfide, activated charcoal, diborane
Exposure routes, symptoms, and target organs: ER: Inh SY: In animals: anoxia, cyan; methemo; lass, dizz, head; liver, kidney inj TO: Blood, liver, kidneys
First aid: Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','eea26b894900d02f83e20c27d9b071eb9d3a63e9390ba0eaebcee66f46351ec2',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0456-nitroglycerine','Nitroglycerine','September 2007, third printing','Publication 2005-149, PDF page 259',NULL,'55-63-0','Nitroglycerine',NULL,'NIOSH 2507 OSHA 43','Glyceryl trinitrate; NG; 1,2,3-Propanetriol trinitrate; Trinitroglycerine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 259.
Formula: CH2NO3CHNO3CH2NO3
RTECS: QX2100000
IDLH: 75 mg/m3
Exposure limits: NIOSH REL: ST 0.1 mg/m3 [skin] OSHA PEL†: C 0.2 ppm (2 mg/m3) [skin]
Measurement methods: NIOSH 2507 OSHA 43
Physical description: Colorless to pale-yellow, viscous liquid or solid (below 56°F). [Note: An explosive ingredient in dynamite (20-40%) with ethylene glycol dinitrate (80-60%).]
Incompatibilities and reactivities: Heat, ozone, shock, acids [Note: An OSHA Class A Explosive (1910.109).]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Throb head; dizz; nau, vomit, abdom pain; hypotension; flush; palp; methemo; delirium, CNS depres; angina; skin irrit TO: CVS, blood, skin, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8f4a75f143224e8198bf9aa7e6dc1295ea90e8f68c2c5009075c072e7505353b',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0457-nitromethane','Nitromethane','September 2007, third printing','Publication 2005-149, PDF page 260',NULL,'75-52-5','Nitromethane',NULL,'NIOSH 2527','Nitrocarbol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 260.
Formula: CH3NO2
RTECS: PA9800000
IDLH: 750 ppm
Exposure limits: NIOSH REL: See Appendix D OSHA PEL: TWA 100 ppm (250 mg/m3)
Measurement methods: NIOSH 2527
Physical description: Colorless, oily liquid with a disagreeable odor.
Incompatibilities and reactivities: Amines; strong acids, alkalis & oxidizers; hydrocarbons & other combustible materials; metallic oxides [Note: Slowly corrodes steel & copper when wet.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Derm; in animals: irrit eyes, resp sys; convuls, narco; liver damage TO: Eyes, skin, CNS, liver
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ce52908a030aede61435f5a4979c94a005466efba9cfe91ad90e04ccd930a391',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0458-2-nitronaphthalene','2-Nitronaphthalene','September 2007, third printing','Publication 2005-149, PDF page 260',NULL,'581-89-5','2-Nitronaphthalene',NULL,'None available','β-Nitronaphthalene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 260.
Formula: C10H7NO2
RTECS: QJ9760000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca* See Appendix A [*Note: Since metabolized to β-Naphthylamine.] OSHA PEL: none
Measurement methods: None available
Physical description: Colorless solid.
Incompatibilities and reactivities: For “Nitrates” in general: Aluminum, cyanides, esters, phosphorus, tin chlorides, thiocyanates, sodium hypophosphite
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit skin, resp sys; derm; [carc] TO: Skin, resp sys [bladder cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','18072b8099db1be9073bbdefc2d82cf67caf438b6f49c8e5b67944b0fcc26770',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0459-1-nitropropane','1-Nitropropane','September 2007, third printing','Publication 2005-149, PDF page 261',NULL,'108-03-2','1-Nitropropane',NULL,'OSHA 46','Nitropropane, 1-NP','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 261.
Formula: CH3CH2CH2NO2
RTECS: TZ5075000
IDLH: 1000 ppm
Exposure limits: NIOSH REL: TWA 25 ppm (90 mg/m3) OSHA PEL: TWA 25 ppm (90 mg/m3)
Measurement methods: OSHA 46
Physical description: Colorless liquid with a somewhat disagreeable odor.
Incompatibilities and reactivities: Amines; strong acids, alkalis & oxidizers; hydrocarbons & other combustible materials; metal oxides
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes; head, nau, vomit, diarr; in animals: liver, kidney damage TO: Eyes, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','857a44718aae7ab54c013d0dad605c41b15c043d1d5a76815c3fe4f5ef302bb4',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0460-2-nitropropane','2-Nitropropane','September 2007, third printing','Publication 2005-149, PDF page 261',NULL,'79-46-9','2-Nitropropane',NULL,'NIOSH 2528 OSHA 15, 46','Dimethylnitromethane, iso-Nitropropane, 2-NP','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 261.
Formula: (CH3)2CH(NO2)
RTECS: TZ5250000
IDLH: Ca [100 ppm]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL†: TWA 25 ppm (90 mg/m3)
Measurement methods: NIOSH 2528 OSHA 15, 46
Physical description: Colorless liquid with a pleasant, fruity odor.
Incompatibilities and reactivities: Amines; strong acids, alkalis & oxidizers; metal oxides; combustible materials
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, resp sys; head, anor, nau, vomit, diarr; kidney, liver damage; [carc] TO: Eyes, skin, resp sys, CNS, kidneys, liver [in animals: liver tumors]
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4af01478827051e4042c4040d5e8e6c4927c5d869f0d935dfce9473445f1bec7',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0461-n-nitrosodimethylamine','N-Nitrosodimethylamine','September 2007, third printing','Publication 2005-149, PDF page 262',NULL,'62-75-9','N-Nitrosodimethylamine',NULL,'NIOSH 2522 OSHA 38','Dimethylnitrosamine; N,N-Dimethylnitrosamine; DMNA; N-Methyl-N-nitroso-methanamine; NDMA; N-Nitroso-N,N-dimethylamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 262.
Formula: (CH3)2N2O
RTECS: IQ0525000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: [1910.1016] See Appendix B
Measurement methods: NIOSH 2522 OSHA 38
Physical description: Yellow, oily liquid with a faint, characteristic odor.
Incompatibilities and reactivities: Strong oxidizers [Note: Should be stored in dark bottles.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Nau, vomit, diarr, abdom cramps; head; fever; enlarged liver, jaun; decr liver, kidney, pulm func; [carc] TO: Liver, kidneys,lungs [in animals; lung, kidney, liver & nasal cavity tumors]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','cb5e450dca2984a2094db0207b39fc5d355fe1463e0702f72f2bdd0cfb6b8b5d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0462-m-nitrotoluene','m-Nitrotoluene','September 2007, third printing','Publication 2005-149, PDF page 262',NULL,'99-08-1','m-Nitrotoluene',NULL,'NIOSH 2005','m-Methylnitrobenzene, 3-Methylnitrobenzene, meta-Nitrotoluene, 3-Nitrotoluene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 262.
Formula: NO2C6H4CH3
RTECS: XT2975000
IDLH: 200 ppm
Exposure limits: NIOSH REL: TWA 2 ppm (11 mg/m3) [skin] OSHA PEL†: TWA 5 ppm (30 mg/m3) [skin]
Measurement methods: NIOSH 2005
Physical description: Yellow liquid with a weak, aromatic odor. [Note: A solid below 59°F.]
Incompatibilities and reactivities: Strong oxidizers, sulfuric acid
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Anoxia, cyan; head, lass, dizz; ataxia; dysp; tacar; nau, vomit TO: Blood, CNS, CVS, skin, GI tract
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 232','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ad5e999e2b7209dadd60117b10b6fc96c2c580a7425de39f2382f7613f71fccb',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0463-o-nitrotoluene','o-Nitrotoluene','September 2007, third printing','Publication 2005-149, PDF page 263',NULL,'88-72-2','o-Nitrotoluene',NULL,'NIOSH 2005','o-Methylnitrobenzene, 2-Methylnitrobenzene, ortho-Nitrotoluene, 2-Nitrotoluene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 263.
Formula: NO2C6H4CH3
RTECS: XT3150000
IDLH: 200 ppm
Exposure limits: NIOSH REL: TWA 2 ppm (11 mg/m3) [skin] OSHA PEL†: TWA 5 ppm (30 mg/m3) [skin]
Measurement methods: NIOSH 2005
Physical description: Yellow liquid with a weak, aromatic odor. [Note: A solid below 25°F.]
Incompatibilities and reactivities: Strong oxidizers, sulfuric acid
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Anoxia, cyan; head, lass, dizz; ataxia; dysp; tacar; nau, vomit TO: Blood, CNS, CVS, skin, GI tract
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed N','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','287821478f6bb33aa5122b03592b27c2702189f867cfc4c3dd96d34d57234d2c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0464-p-nitrotoluene','p-Nitrotoluene','September 2007, third printing','Publication 2005-149, PDF page 263',NULL,'99-99-0','p-Nitrotoluene',NULL,'NIOSH 2005','p-Methylnitrobenzene, 4-Methylnitrobenzene, para-Nitrotoluene, 4-Nitrotoluene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 263.
Formula: NO2C6H4CH3
RTECS: XT3325000
IDLH: 200 ppm
Exposure limits: NIOSH REL: TWA 2 ppm (11 mg/m3) [skin] OSHA PEL†: TWA 5 ppm (30 mg/m3) [skin]
Measurement methods: NIOSH 2005
Physical description: Crystalline solid with a weak, aromatic odor.
Incompatibilities and reactivities: Strong oxidizers, sulfuric acid
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Anoxia, cyan; head, lass, dizz; ataxia; dysp; tacar; nau, vomit TO: Blood, CNS, CVS, skin, GI tract
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 233','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bef98d32a456fa2c1e1319dd7b28d887b5779394442c47110fb848b9b3503b0e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0465-nitrous-oxide','Nitrous oxide','September 2007, third printing','Publication 2005-149, PDF page 264',NULL,'10024-97-2','Nitrous oxide',NULL,'NIOSH 3800, 6600 OSHA ID166','Dinitrogen monoxide, Hyponitrous acid anhydride, Laughing gas','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 264.
Formula: N2O
RTECS: QX1350000
IDLH: N.D.
Exposure limits: NIOSH REL*: TWA 25 ppm (46 mg/m3) (TWA over the time exposed) [*Note: REL for exposure to waste anesthetic gas.] OSHA PEL: none
Measurement methods: NIOSH 3800, 6600 OSHA ID166
Physical description: Colorless gas with a slightly sweet odor. [inhalation anesthetic] [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Aluminum, boron, hydrazine, lithium hydride, phosphine, sodium
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Dysp; drow, head; asphy; repro effects; liquid: frostbite TO: Resp sys, CNS, repro sys
First aid: Eye: Frostbite Skin: Frostbite Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2c6e04508ca08061375ebb4de95b83ea65ec7bf76858cc44ccb869920d44bf5c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0466-nonane','Nonane','September 2007, third printing','Publication 2005-149, PDF page 264',NULL,'111-84-2','Nonane',NULL,'None available','n-Nonane, Nonyl hydride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 264.
Formula: CH3(CH2)7CH3
RTECS: RA6115000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 200 ppm (1050 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless liquid with a gasoline-like odor.
Incompatibilities and reactivities: Strong oxidizers (e.g., peroxides, nitrates, perchlorates)
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; head, drow, dizz, conf, nau, tremor, inco; chemical pneu (aspir liquid) TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed 234','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','26989f5669fb35c645583debcf0eb0782de552245241615c1e66ff43e33acbd5',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0467-1-nonanethiol','1-Nonanethiol','September 2007, third printing','Publication 2005-149, PDF page 265',NULL,'1455-21-6','1-Nonanethiol',NULL,'None available','1-Mercaptononane, n-Nonyl mercaptan, Nonylthiol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 265.
Formula: CH3(CH2)8SH
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.5 ppm (3.3 mg/m3) [15-minute] OSHA PEL: none
Measurement methods: None available
Physical description: Liquid.
Incompatibilities and reactivities: Oxidizers, reducing agents, strong acids & bases, alkali metals
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; lass, cyan, incr respiration, nau, drow, head, vomit TO: Eyes, skin, resp sys, blood, CNS
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0250380e953f17a0c5ac40c41f9c846e680f0c4ae663a2772656411a2321acd8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0468-octachloronaphthalene','Octachloronaphthalene','September 2007, third printing','Publication 2005-149, PDF page 265',NULL,'2234-13-1','Octachloronaphthalene',NULL,'NIOSH S97 (II-2)','Halowax® 1051; 1,2,3,4,5,6,7,8-Octachloronaphthalene; Perchloronaphthalene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 265.
Formula: C10Cl8
RTECS: QK0250000
IDLH: See Appendix F
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 ST 0.3 mg/m3 [skin] OSHA PEL†: TWA 0.1 mg/m3 [skin]
Measurement methods: NIOSH S97 (II-2)
Physical description: Waxy, pale-yellow solid with an aromatic odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Acne-form derm; liver damage, jaun TO: Skin, liver
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed 235','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d8f9d222c1c30f380b445b8e8174c17f8c536583eaf397fd8559a8e3ea1b12a3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0469-1-octadecanethiol','1-Octadecanethiol','September 2007, third printing','Publication 2005-149, PDF page 266',NULL,'2885-00-9','1-Octadecanethiol',NULL,'None available','1-Mercaptooctadecane, Octadecyl mercaptan, Stearyl mercaptan','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 266.
Formula: CH3(CH2)17SH
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.5 ppm (5.9 mg/m3) [15-minute] OSHA PEL: none
Measurement methods: None available
Physical description: Solid or liquid (above 77°F).
Incompatibilities and reactivities: Oxidizers, reducing agents, strong acids & bases, alkali metals
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; head, dizz, lass, cyan, nau, convuls TO: Eyes, skin, resp sys, CNS, blood
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5b13807105ed30cba3b45e7f0584d5946bc890dca868cb3725b5bf1d12451f3c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0470-octane','Octane','September 2007, third printing','Publication 2005-149, PDF page 266',NULL,'111-65-9','Octane',NULL,'NIOSH 1500 OSHA 7','n-Octane, normal-Octane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 266.
Formula: CH3[CH2]6CH3
RTECS: RG8400000
IDLH: 1000 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 75 ppm (350 mg/m3) C 385 ppm (1800 mg/m3) [15-minute] OSHA PEL†: TWA 500 ppm (2350 mg/m3)
Measurement methods: NIOSH 1500 OSHA 7
Physical description: Colorless liquid with a gasoline-like odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose; drow; derm; chemical pneu (aspir liquid); in animals: narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','38c6e9cc7450a5598ca5088d098470b38dfebea49f98a7c4e65d85608bc01583',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0471-1-octanethiol','1-Octanethiol','September 2007, third printing','Publication 2005-149, PDF page 267',NULL,'111-88-6','1-Octanethiol',NULL,'NIOSH 2510','1-Mercaptooctane, n-Octyl mercaptan, Octylthiol, 1-Octylthiol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 267.
Formula: CH3(CH2)7SH
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.5 ppm (3.0 mg/m3) [15-minute] OSHA PEL: none
Measurement methods: NIOSH 2510
Physical description: Water-white liquid with a mild odor.
Incompatibilities and reactivities: Oxidizers, reducing agents, strong acids & bases, alkali metals
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; lass, cyan, incr respiration, nau, drow, head, vomit TO: Eyes, skin, resp sys, blood, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bee2ac8424980b9f9524d4f0b2d0366f570f5c100e4b784e7f579f8e9db57e5f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0472-oil-mist-mineral','Oil mist (mineral)','September 2007, third printing','Publication 2005-149, PDF page 267',NULL,'8012-95-1','Oil mist (mineral)',NULL,'NIOSH 5026, 5524','Heavy mineral oil mist, Paraffin oil mist, White mineral oil mist','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 267.
RTECS: PY8030000
IDLH: 2500 mg/m3
Exposure limits: NIOSH REL: TWA 5 mg/m3 ST 10 mg/m3 OSHA PEL: TWA 5 mg/m3
Measurement methods: NIOSH 5026, 5524
Physical description: Colorless, oily liquid aerosol dispersed in air. [Note: Has an odor like burned lubricating oil.]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, resp sys TO: Eyes, skin, resp sys
First aid: Skin: Soap wash Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7269c764d0362bb32843ca9fbd7b8b28f11d1e33373b6c487bdb09cf6dfcd6b4',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0473-osmium-tetroxide','Osmium tetroxide','September 2007, third printing','Publication 2005-149, PDF page 268',NULL,'20816-12-0','Osmium tetroxide',NULL,'None available','Osmic acid anhydride, Osmium oxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 268.
Formula: OsO4
RTECS: RN1140000
IDLH: 1 mg/m3
Exposure limits: NIOSH REL: TWA 0.002 mg/m3 (0.0002 ppm) ST 0.006 mg/m3 (0.0006 ppm) OSHA PEL†: TWA 0.002 mg/m3
Measurement methods: None available
Physical description: Colorless, crystalline solid or pale-yellow mass with an unpleasant, acrid, chlorine-like odor. [Note: A liquid above 105°F.]
Incompatibilities and reactivities: Hydrochloric acid, easily oxidized organic materials [Note: Begins to sublime below BP. Contact with other materials may cause fire.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, resp sys; lac, vis dist; conj; head; cough, dysp; derm TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c7f9a2951df90b3ed49d153d004d383cfccef820308a7ac2a95dd28b287f4790',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0474-oxalic-acid','Oxalic acid','September 2007, third printing','Publication 2005-149, PDF page 268',NULL,'144-62-7','Oxalic acid',NULL,'None available','Ethanedioic acid, Oxalic acid (aqueous), Oxalic acid dihydrate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 268.
Formula: HOOCCOOH×2H2O
RTECS: RO2450000
IDLH: 500 mg/m3
Exposure limits: NIOSH REL: TWA 1 mg/m3 ST 2 mg/m3 OSHA PEL†: TWA 1 mg/m3
Measurement methods: None available
Physical description: Colorless, odorless powder or granular solid. [Note: The anhydrous form (COOH)2 is an odorless, white solid.]
Incompatibilities and reactivities: Strong oxidizers, silver compounds, strong alkalis, chlorites [Note: Gives off water of crystallization at 215°F and begins to sublime.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; eye burns; local pain, cyan; shock, collapse, convuls; kidney damage TO: Eyes, skin, resp sys, kidneys
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9fd387f961460c3facee3d362a1da85f3baa8ced4638d34ae242e097a32d9d04',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0475-oxygen-difluoride','Oxygen difluoride','September 2007, third printing','Publication 2005-149, PDF page 269',NULL,'7783-41-7','Oxygen difluoride',NULL,'None available','Difluorine monoxide, Fluorine monoxide, Oxygen fluoride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 269.
Formula: OF2
RTECS: RS2100000
IDLH: 0.5 ppm
Exposure limits: NIOSH REL: C 0.05 ppm (0.1 mg/m3) OSHA PEL†: TWA 0.05 ppm (0.1 mg/m3)
Measurement methods: None available
Physical description: Colorless gas with a peculiar, foul odor. [Note: Shipped as a nonliquefied compressed gas.]
Incompatibilities and reactivities: Combustible materials, chlorine, bromine, iodine, platinum, metal oxides, moist air, hydrogen sulfide, hydrocarbons, water [Note: Reacts very slowly with water to form hydrofluoric acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, resp sys; head; pulm edema; eye, skin burns (from contact with the gas under pressure) TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e31ffdbd121e6dacb66a5e7b03bdf9c4e315e1ef3cc8638a4956008981e164ca',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0476-ozone','Ozone','September 2007, third printing','Publication 2005-149, PDF page 269',NULL,'10028-15-6','Ozone',NULL,'OSHA ID214','Triatomic oxygen','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 269.
Formula: O3
RTECS: RS8225000
IDLH: 5 ppm
Exposure limits: NIOSH REL: C 0.1 ppm (0.2 mg/m3) OSHA PEL†: TWA 0.1 ppm (0.2 mg/m3)
Measurement methods: OSHA ID214
Physical description: Colorless to blue gas with a very pungent odor.
Incompatibilities and reactivities: All oxidizable materials (both organic & inorganic)
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, muc memb; pulm edema; chronic resp disease TO: Eyes, resp sys
First aid: Eye: Medical attention Breath: Fresh air; 100% O2','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0e80b85fc5b87af382e7a1c4f8c8ce0c2ab7a3001c97996eee3d39054909729d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0477-paraffin-wax-fume','Paraffin wax fume','September 2007, third printing','Publication 2005-149, PDF page 270',NULL,'8002-74-2','Paraffin wax fume',NULL,'OSHA PV2047','Paraffin fume, Paraffin scale fume','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 270.
Formula: CnH2n+2
RTECS: RV0350000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 2 mg/m3 OSHA PEL†: none
Measurement methods: OSHA PV2047
Physical description: Paraffin wax is a white to slightly yellowish, odorless solid. [Note: Consists of a mixture of high molecular weight hydrocarbons (e.g., C36H74).]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, resp sys; discomfort, nau TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','038fc43df579ee64840220c0e45d9c97978af24894105aaca86ec258c1883c1e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0478-paraquat-paraquat-dichloride','Paraquat (Paraquat dichloride)','September 2007, third printing','Publication 2005-149, PDF page 270',NULL,'1910-42-5','Paraquat (Paraquat dichloride)',NULL,'NIOSH 5003','1,1''-Dimethyl-4,4''-bipyridinium dichloride; N,N''-Dimethyl-4,4''-bipyridinium dichloride; Paraquat chloride; Paraquat dichloride [Note: Paraquat is a cation (C12H14N2 ++; 1,1-Dimethyl-4,4-bipyridinium ion); the commercial product is the dichloride salt of paraquat.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 270.
Formula: CH3(C5H4N)2CH3×2Cl
RTECS: DW2275000
IDLH: 1 mg/m3
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 (resp) [skin] OSHA PEL†: TWA 0.5 mg/m3 (resp) [skin]
Measurement methods: NIOSH 5003
Physical description: Yellow solid with a faint, ammonia-like odor. [herbicide] [Note: Paraquat may also be found commercially as a methyl sulfate salt C12H14N2×2CH3SO4.]
Incompatibilities and reactivities: Strong oxidizers, alkylaryl-sulfonate wetting agents [Note: Corrosive to metals. Decomposes in presence of ultraviolet light.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat, resp sys; epis; derm; fingernail damage; irrit GI tract; heart, liver, kidney damage TO: Eyes, skin, resp sys, heart, liver, kidneys, GI tract
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e7c9db77dec79c39fa420466d14318842cc9a6165defd7b52b6f21bb4cba3763',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0479-parathion','Parathion','September 2007, third printing','Publication 2005-149, PDF page 271',NULL,'56-38-2','Parathion',NULL,'NIOSH 5600 OSHA 62','O,O-Diethyl-O(p-nitrophenyl) phosphorothioate; Diethyl parathion; Ethyl parathion; Parathion-ethyl','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 271.
Formula: (C2H5O)2P(S)OC6H4NO2
RTECS: TF4550000
IDLH: 10 mg/m3
Exposure limits: NIOSH REL: TWA 0.05 mg/m3 [skin] OSHA PEL: TWA 0.1 mg/m3 [skin]
Measurement methods: NIOSH 5600 OSHA 62
Physical description: Pale-yellow to dark-brown liquid with a garlic-like odor. [Note: A solid below 43°F. Pesticide that may be absorbed on a dry carrier.]
Incompatibilities and reactivities: Strong oxidizers, alkaline materials
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; miosis; rhin; head; chest tight, wheez, lar spasm, salv, cyan; anor, nau, vomit, abdom cramps, diarr; sweat; musc fasc, lass, para; dizz, conf, ataxia; convuls, coma; low BP; card irreg TO: Eyes, skin, resp sys, CNS, CVS, blood chol
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2b314e6d9ca02b3c45b1d6720d19d4be277e4e353ef8c0c6e781af159ac1525b',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0480-particulates-not-otherwise-regulated','Particulates not otherwise regulated','September 2007, third printing','Publication 2005-149, PDF page 271',NULL,NULL,'Particulates not otherwise regulated',NULL,'NIOSH 0500, 0600','”Inert” dusts, Nuisance dusts, PNOR [Note: Includes all inert or nuisance dusts, whether mineral, inorganic, not listed specifically in 1910.1000.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 271.
IDLH: N.D.
Exposure limits: NIOSH REL: See Appendix D OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: Dusts from solid substances without specific occupational exposure standards.
Incompatibilities and reactivities: Varies
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, throat, upper resp sys TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','15eaee0dffd0727b2d98fb280035aa55a14abc86f61a0b9912eede6a241ff3e6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0481-pentaborane','Pentaborane','September 2007, third printing','Publication 2005-149, PDF page 272',NULL,'19624-22-7','Pentaborane',NULL,'None available','Pentaboron nonahydride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 272.
Formula: B5H9
RTECS: RY8925000
IDLH: 1 ppm
Exposure limits: NIOSH REL: TWA 0.005 ppm (0.01 mg/m3) ST 0.015 ppm (0.03 mg/m3) OSHA PEL†: TWA 0.005 ppm (0.01 mg/m3)
Measurement methods: None available
Physical description: Colorless liquid with a pungent odor like sour milk.
Incompatibilities and reactivities: Oxidizers, halogens, water, halogenated hydrocarbons [Note: May ignite SPONTANEOUSLY in moist air. Corrosive to natural rubber. Hydrolyzes slowly with heat in water to form boric acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; dizz, head, drow, inco, tremor, convuls, behavioral changes; tonic spasm face, neck, abdom, limbs TO: Eyes, skin, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','339c602badcf6cd83151222f65f9d61c2959698e0a19edc33d4cd47a70fd14c4',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0482-pentachloroethane','Pentachloroethane','September 2007, third printing','Publication 2005-149, PDF page 272',NULL,'76-01-7','Pentachloroethane',NULL,'NIOSH 2517','Ethane pentachloride, Pentalin','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 272.
Formula: CHCl2CCl3
RTECS: KI6300000
IDLH: N.D.
Exposure limits: NIOSH REL: Handle with care in the workplace. See Appendix C (Chloroethanes) OSHA PEL: none
Measurement methods: NIOSH 2517
Physical description: Colorless liquid with a sweetish, chloroform-like odor.
Incompatibilities and reactivities: (Sodium-potassium alloy + bromoform), alkalis, metals, water [Note: Hydrolysis produces dichloroacetic acid. Reaction with alkalis & metals produces spontaneously explosive chloroacetylenes.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: irrit eyes, skin; lass, restless, irreg respiration, musc inco; liver, kidney, lung changes TO: Eyes, skin, resp sys, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bff0962b315ed3d5b817833b15b86effaff6eb67b72f65846be55f3e09f6d476',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0483-pentachloronaphthalene','Pentachloronaphthalene','September 2007, third printing','Publication 2005-149, PDF page 273',NULL,'1321-64-8','Pentachloronaphthalene',NULL,'NIOSH S96 (II-2)','Halowax® 1013; 1,2,3,4,5-Pentachloronaphthalene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 273.
Formula: C10H3Cl5
RTECS: QK0300000
IDLH: See Appendix F
Exposure limits: NIOSH REL: TWA 0.5 mg/m3 [skin] OSHA PEL: TWA 0.5 mg/m3 [skin]
Measurement methods: NIOSH S96 (II-2)
Physical description: Pale-yellow or white solid or powder with an aromatic odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Head, lass, dizz, anor; pruritus, acne-form skin eruptions; jaun, liver nec TO: Skin, liver, CNS
First aid: Eye: Irr immed Skin: Soap prompt/molten flush immed Breath: Resp support Swallow: Medical Attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8f8e8dcbdb901643b55aa9ec0f5d24cca5a7bed45f174afe0d7737f2fe412fd3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0484-pentachlorophenol','Pentachlorophenol','September 2007, third printing','Publication 2005-149, PDF page 273',NULL,'87-86-5','Pentachlorophenol',NULL,'NIOSH 5512','PCP; Penta; 2,3,4,5,6-Pentachlorophenol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 273.
Formula: C6Cl5OH
RTECS: SM6300000
IDLH: 2.5 mg/m3
Exposure limits: NIOSH REL: TWA 0.5 mg/m3 [skin] OSHA PEL: TWA 0.5 mg/m3 [skin]
Measurement methods: NIOSH 5512
Physical description: Colorless to white, crystalline solid with a benzene-like odor. [fungicide]
Incompatibilities and reactivities: Strong oxidizers, acids, alkalis
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose, throat; sneez, cough; lass, anor, low-wgt; sweat; head, dizz; nau, vomit; dysp, chest pain; high fever; derm TO: Eyes, skin, resp sys, CVS, liver, kidneys, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c8d611c7db3f4b59c07eaf1241e9473c2ef6332f73ae3c60cf198615b432f8cf',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0485-pentaerythritol','Pentaerythritol','September 2007, third printing','Publication 2005-149, PDF page 274',NULL,'115-77-5','Pentaerythritol',NULL,'NIOSH 0500, 0600','2,2-bis(Hydroxymethyl)-1,3-propanediol; Methane tetramethylol; Monopentaerythritol; PE; Tetrahydroxymethylolmethane; Tetramethylolmethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 274.
Formula: C(CH2OH)4
RTECS: RZ2490000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: Colorless to white, crystalline, odorless powder. [Note: Technical grade is 88% monopentaerythritol & 12% dipentaerythritol.]
Incompatibilities and reactivities: Organic acids, oxidizers [Note: Explosive compound is formed when a mixture of PE & thiophosphoryl chloride is heated.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, resp sys TO: Eyes, resp sys
First aid: Eye: Irr immed Skin: Water wash Breath: Fresh air Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2947dbd9df74a0685f42604ea252d3c353b3052a0aeccacce9df7856eee394f6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0486-n-pentane','n-Pentane','September 2007, third printing','Publication 2005-149, PDF page 274',NULL,'109-66-0','n-Pentane',NULL,'NIOSH 1500 OSHA 7','Pentane, normal-Pentane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 274.
Formula: CH3[CH2]3CH3
RTECS: RZ9450000
IDLH: 1500 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 120 ppm (350 mg/m3) C 610 ppm (1800 mg/m3) [15-minute] OSHA PEL†: TWA 1000 ppm (2950 mg/m3)
Measurement methods: NIOSH 1500 OSHA 7
Physical description: Colorless liquid with a gasoline-like odor. [Note: A gas above 97°F. May be utilized as a fuel.]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose; derm; chemical pneu (aspir liquid); drow; in animals: narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','96c5f6e9eeba76ab62ea8b6685322e6325da2ce1a5af611022b12c559d01f01c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0487-1-pentanethiol','1-Pentanethiol','September 2007, third printing','Publication 2005-149, PDF page 275',NULL,'110-66-7','1-Pentanethiol',NULL,'None available','Amyl hydrosulfide, Amyl mercaptan, Amyl sulfhydrate, Pentyl mercaptan','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 275.
Formula: CH3(CH2)4SH
RTECS: SA3150000
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.5 ppm (2.1 mg/m3) [15-minute] OSHA PEL: none
Measurement methods: None available
Physical description: Water-white to yellowish liquid with a strong, garlic-like odor.
Incompatibilities and reactivities: Oxidizers, reducing agents, alkali metals, calcium hypochlorite, concentrated nitric acid
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat, resp sys; head, nau, dizz; vomit, diarr; derm, skin sens TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b7858f06b896fa0c4da866e3df2b4e09c25edc1beb418107a82118ddd6b3aa61',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0488-2-pentanone','2-Pentanone','September 2007, third printing','Publication 2005-149, PDF page 275',NULL,'107-87-9','2-Pentanone',NULL,'NIOSH 1300, 2555','Ethyl acetone, Methyl propyl ketone, MPK','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 275.
Formula: CH3COCH2CH2CH3
RTECS: SA7875000
IDLH: 1500 ppm
Exposure limits: NIOSH REL: TWA 150 ppm (530 mg/m3) OSHA PEL†: TWA 200 ppm (700 mg/m3)
Measurement methods: NIOSH 1300, 2555
Physical description: Colorless to water-white liquid with a characteristic acetone-like odor.
Incompatibilities and reactivities: Oxidizers, bromine trifluoride
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; head; derm; narco, coma TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','70ebc283abd480f4b07c2d669720771d6dc56eeac37c92e24eddfc5888e8faa9',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0489-perchloromethyl-mercaptan','Perchloromethyl mercaptan','September 2007, third printing','Publication 2005-149, PDF page 276',NULL,'594-42-3','Perchloromethyl mercaptan',NULL,'None available','PCM, PMM, Trichloromethane sulfenyl chloride, Trichloromethyl sulfur chloride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 276.
Formula: Cl3CSCl
RTECS: PB0370000
IDLH: 10 ppm
Exposure limits: NIOSH REL: TWA 0.1 ppm (0.8 mg/m3) OSHA PEL: TWA 0.1 ppm (0.8 mg/m3)
Measurement methods: None available
Physical description: Pale-yellow, oily liquid with an unbearable, acrid odor.
Incompatibilities and reactivities: Alkalis, amines, hot iron, water [Note: Corrosive to most metals. Forms HCl, sulfur & CO2 on contact with water.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; lac; cough, dysp, deep breath pain, coarse rales; vomit; pallor, tacar; acidosis; anuria; liver, kidney damage TO: Eyes, skin, resp sys, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7a2fee15aa6b7d23cee56779bb3949f0b3bb348d81dcc872813823ce9926af75',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0490-perchloryl-fluoride','Perchloryl fluoride','September 2007, third printing','Publication 2005-149, PDF page 276',NULL,'7616-94-6','Perchloryl fluoride',NULL,'None available','Chlorine fluoride oxide, Chlorine oxyfluoride, Trioxychlorofluoride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 276.
Formula: ClO3F
RTECS: SD1925000
IDLH: 100 ppm
Exposure limits: NIOSH REL: TWA 3 ppm (14 mg/m3) ST 6 ppm (28 mg/m3) OSHA PEL†: TWA 3 ppm (13.5 mg/m3)
Measurement methods: None available
Physical description: Colorless gas with a characteristic, sweet odor. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Combustibles, strong bases, amines, finely divided metals, reducing agents, alcohols
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Irrit resp sys; liquid: frostbite; in animals: methemo; cyan; lass, dizz, head; pulm edema; pneu; anoxia TO: Skin, resp sys, blood
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b852d927566a4ad1b7ac116016f7f80a2c64291d40e2fc74cb57b4d10939d48e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0491-perlite','Perlite','September 2007, third printing','Publication 2005-149, PDF page 277',NULL,'93763-70-3','Perlite',NULL,'NIOSH 0500, 0600','Expanded perlite [Note: An amorphous material consisting of fused sodium potassium aluminum silicate.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 277.
RTECS: SD5254000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: Odorless, light-gray to glassy-black solid. [Note: Expanded perlite is a fluffy, white particulate.]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, throat, upper resp sys TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b97411f273b8f3b47e1fc36e29bd476357f1a63a04235e94d2cf7aa7bf11b017',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0492-petroleum-distillates-naphtha','Petroleum distillates (naphtha)','September 2007, third printing','Publication 2005-149, PDF page 277',NULL,'8002-05-9','Petroleum distillates (naphtha)',NULL,'NIOSH 1550','Aliphatic petroleum naphtha, Petroleum naphtha, Rubber solvent','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 277.
RTECS: SE7449000
IDLH: 1100 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 350 mg/m3 C 1800 mg/m3 [15-minute] OSHA PEL†: TWA 500 ppm (2000 mg/m3)
Measurement methods: NIOSH 1550
Physical description: Colorless liquid with a gasoline- or kerosene-like odor. [Note: A mixture of paraffins (C5 to C13) that may contain a small amount of aromatic hydrocarbons.]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose, throat; dizz, drow, head, nau; dry cracked skin; chemical pneu (aspir liquid) TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2e7bbfc0b482daa7d589346f2ec33d3f164a665029c872dffbb0b514cb3dd68f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0493-phenol','Phenol','September 2007, third printing','Publication 2005-149, PDF page 278',NULL,'108-95-2','Phenol',NULL,'NIOSH 2546 OSHA 32','Carbolic acid, Hydroxybenzene, Monohydroxybenzene, Phenyl alcohol, Phenyl hydroxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 278.
Formula: C6H5OH
RTECS: SJ3325000
IDLH: 250 ppm
Exposure limits: NIOSH REL: TWA 5 ppm (19 mg/m3) [skin] C 15.6 ppm (60 mg/m3) [15-minute] OSHA PEL: TWA 5 ppm (19 mg/m3) [skin]
Measurement methods: NIOSH 2546 OSHA 32
Physical description: Colorless to light-pink, crystalline solid with a sweet, acrid odor. [Note: Phenol liquefies by mixing with about 8% water.]
Incompatibilities and reactivities: Strong oxidizers, calcium hypochlorite, aluminum chloride, acids
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose, throat; anor, low-wgt; lass, musc ache, pain; dark urine; cyan; liver, kidney damage; skin burns; derm; ochronosis; tremor, convuls, twitch TO: Eyes, skin, resp sys, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ea8e1237944f178f7f01211336cba4583ff22587411446b7a9b30af3af389979',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0494-phenothiazine','Phenothiazine','September 2007, third printing','Publication 2005-149, PDF page 278',NULL,'92-84-2','Phenothiazine',NULL,'OSHA PV2048','Dibenzothiazine, Fenothiazine, Thiodiphenylamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 278.
Formula: S(C6H4)2NH
RTECS: SN5075000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 mg/m3 [skin] OSHA PEL†: none
Measurement methods: OSHA PV2048
Physical description: Grayish-green to greenish-yellow solid. [insecticide]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Itching, irrit, reddening skin; hepatitis, hemolytic anemia, abdom cramps, tacar; kidney damage; skin photo sens TO: Skin, CVS, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6b1a07073973c0c09e71a50b8e8d6a2af815a9aca9e632e04097aac2f8ca8e04',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0495-p-phenylene-diamine','p-Phenylene diamine','September 2007, third printing','Publication 2005-149, PDF page 279',NULL,'106-50-3','p-Phenylene diamine',NULL,'OSHA 87','4-Aminoaniline; 1,4-Benzenediamine; p-Diaminobenzene; 1,4-Diaminobenzene; 1,4-Phenylene diamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 279.
Formula: C6H4(NH2)2
RTECS: SS8050000
IDLH: 25 mg/m3
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 [skin] OSHA PEL: TWA 0.1 mg/m3 [skin]
Measurement methods: OSHA 87
Physical description: White to slightly red, crystalline solid.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit pharynx, larynx; bronchial asthma; sens derm TO: Resp sys, skin
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','71e05744b3c7a5ea460aa43f3fd0d59a5475b62b31427e63c530f11a53fdf6ae',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0496-phenyl-ether-vapor','Phenyl ether (vapor)','September 2007, third printing','Publication 2005-149, PDF page 279',NULL,'101-84-8','Phenyl ether (vapor)',NULL,'NIOSH 1617 OSHA PV2022','Diphenyl ether, Diphenyl oxide, Phenoxy benzene, Phenyl oxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 279.
Formula: C6H5OC6H5
RTECS: KN8970000
IDLH: 100 ppm
Exposure limits: NIOSH REL: TWA 1 ppm (7 mg/m3) OSHA PEL: TWA 1 ppm (7 mg/m3)
Measurement methods: NIOSH 1617 OSHA PV2022
Physical description: Colorless, crystalline solid or liquid (above 82°F) with a geranium-like odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, nose, skin; nau TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','45bf1696131931c0e3abd66c26d877397b4d02554b69578bcb94498fae0aa9db',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0497-phenyl-ether-biphenyl-mixture-vapor','Phenyl ether-biphenyl mixture (vapor)','September 2007, third printing','Publication 2005-149, PDF page 280',NULL,'8004-13-5','Phenyl ether-biphenyl mixture (vapor)',NULL,'NIOSH 2013','Diphenyl oxide-diphenyl mixture, Dowtherm® A','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 280.
Formula: C6H5OC6H5/C6H5C6H5
RTECS: DV1500000
IDLH: 10 ppm
Exposure limits: NIOSH REL: TWA 1 ppm (7 mg/m3) OSHA PEL: TWA 1 ppm (7 mg/m3)
Measurement methods: NIOSH 2013
Physical description: Colorless to straw-colored liquid or solid (below 54°F) with a disagreeable, aromatic odor. [Note: A mixture typically contains 75% phenyl ether & 25% biphenyl.]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, nose, skin; nau TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','78d70f34833054658f0a9b995d0b5f95c0ee4ffc65cda54fd3dd0aeee5f4d1bf',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0498-phenyl-glycidyl-ether','Phenyl glycidyl ether','September 2007, third printing','Publication 2005-149, PDF page 280',NULL,'122-60-1','Phenyl glycidyl ether',NULL,'NIOSH 1619 OSHA 7','1,2-Epoxy-3-phenoxy propane; Glycidyl phenyl ether; PGE; Phenyl 2,3-epoxypropyl ether','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 280.
Formula: C9H10O2
RTECS: TZ3675000
IDLH: Ca [100 ppm]
Exposure limits: NIOSH REL: Ca C 1 ppm (6 mg/m3) [15-minute] See Appendix A OSHA PEL†: TWA 10 ppm (60 mg/m3)
Measurement methods: NIOSH 1619 OSHA 7
Physical description: Colorless liquid. [Note: A solid below 38°F.]
Incompatibilities and reactivities: Strong oxidizers, amines, strong acids, strong bases
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; upper resp sys; skin sens; narco; possible hemato, repro effects; [carc] TO: Eyes, skin, CNS, hemato sys, repro sys [in animals: nasal cancer]
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f82afaea785200834072265473d12ad5eb2299b3cf128dd9ed37834e9b9af264',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0499-phenylhydrazine','Phenylhydrazine','September 2007, third printing','Publication 2005-149, PDF page 281',NULL,'100-63-0','Phenylhydrazine',NULL,'NIOSH 3518','Hydrazinobenzene, Monophenylhydrazine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 281.
Formula: C6H5NHNH2
RTECS: MV8925000
IDLH: Ca [15 ppm]
Exposure limits: NIOSH REL: Ca C 0.14 ppm (0.6 mg/m3) [2-hr] [skin] See Appendix A OSHA PEL†: TWA 5 ppm (22 mg/m3) [skin]
Measurement methods: NIOSH 3518
Physical description: Colorless to pale-yellow liquid or solid (below 67°F) with a faint, aromatic odor.
Incompatibilities and reactivities: Strong oxidizers, lead dioxide
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Skin sens, hemolytic anemia, dysp, cyan; jaun; kidney damage; vascular thrombosis; [carc] TO: Blood, resp sys, liver, kidneys, skin [in animals: tumors of the lungs, liver, blood vessels & intestine]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8d39e237d8c2d596f94e8dde17d05bb108dd81e091bdda3da91c01045e9f61a0',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0500-n-phenyl-naphthylamine','N-Phenyl-β-naphthylamine','September 2007, third printing','Publication 2005-149, PDF page 281',NULL,'135-88-6','N-Phenyl-β-naphthylamine',NULL,'OSHA 96','2-Anilinonaphthalene, β-Naphthylphenylamine, PBNA, 2-Phenylaminonaphthalene, Phenyl-β-naphthylamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 281.
Formula: C10H7NHC6H5
RTECS: QM4550000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca* See Appendix A [*Note: Since metabolized to β-Naphthylamine.] OSHA PEL: none
Measurement methods: OSHA 96
Physical description: White to yellow crystals or gray to tan flakes or powder. [Note: Commercial product may contain 20-30 ppm of β-Naphthylamine.]
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irritation; leucoplakia; acne, hypersensitivity to sunlight; [carc] TO: Eyes, skin, bladder [bladder cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6706b9bc892b6cffbd32498feb5417c427e3a8f3e10f235603aec79d2e894119',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0501-phenylphosphine','Phenylphosphine','September 2007, third printing','Publication 2005-149, PDF page 282',NULL,'638-21-1','Phenylphosphine',NULL,'None available','Fenylfosfin, PF, Phosphaniline','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 282.
Formula: C6H5PH2
RTECS: SZ2100000
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.05 ppm (0.25 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Clear, colorless liquid with a foul odor.
Incompatibilities and reactivities: None reported [Note: Spontaneously combustible in high concentrations in air. Potential exposure to gaseous PF when polyphosphinates are heated above 392°F.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: blood changes, anemia, testicular degeneration; loss of appetite, diarr, lac, hind leg tremor; derm TO: Blood, CNS, skin, repro sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8d3b17aaad6993c479f3bea1c949807e3a16950693ba9939d04815144e9979e6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0502-phorate','Phorate','September 2007, third printing','Publication 2005-149, PDF page 282',NULL,'298-02-2','Phorate',NULL,'NIOSH 5600','O,O-Diethyl S-(ethylthio)methylphosphorodithioate; O,O-Diethyl S-ethylthiomethylthiothionophosphate; Thimet; Timet','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 282.
Formula: (C2H5O)2P(S)SCH2SC2H5
RTECS: TD9450000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.05 mg/m3 ST 0.2 mg/m3 [skin] OSHA PEL†: none
Measurement methods: NIOSH 5600
Physical description: Clear liquid with a skunk-like odor. [insecticide]
Incompatibilities and reactivities: Water, alkalis [Note: Hydrolyzed in the presence of moisture and by alkalis.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; miosis; rhin; head; chest tight, wheez, lar spasm, salv, cyan; anor, nau, vomit, abdom cramps, diarr; sweat; musc fasc, lass, para; dizz, conf, ataxia; convuls, coma; low BP; card irreg TO: Eyes, skin, resp sys, CNS, CVS, blood chol
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','acf008b5f6c25ecf82e2c95c3b18a5dbeee16374f678ef02fac4dfa2abdae0ac',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0503-phosdrin','Phosdrin','September 2007, third printing','Publication 2005-149, PDF page 283',NULL,'7786-34-7','Phosdrin',NULL,'NIOSH 5600','2-Carbomethoxy-1-methylvinyl dimethyl phosphate, Mevinphos [Note: Commercial product is a mixture of the cis- & trans-isomers.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 283.
Formula: C7H13PO6
RTECS: GQ5250000
IDLH: 4 ppm
Exposure limits: NIOSH REL: TWA 0.01 ppm (0.1 mg/m3) [skin] ST 0.03 ppm (0.3 mg/m3) OSHA PEL†: TWA 0.1 mg/m3 [skin]
Measurement methods: NIOSH 5600
Physical description: Pale-yellow to orange liquid with a weak odor. [Note: Insecticide that may be absorbed on a dry carrier.]
Incompatibilities and reactivities: Strong oxidizers [Note: Corrosive to cast iron, some stainless steels & brass.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; miosis; rhin; head; chest tight, wheez, lar spasm, salv, cyan; anor, nau, vomit, abdom cramps, diarr; para; ataxia, convuls; low BP, card irreg TO: Eyes, skin, resp sys, CNS, CVS, blood chol
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6786341715c08ed56d6e2abc92d766daae825e0f3ceb412310adfd6c4454fdcb',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0504-phosgene','Phosgene','September 2007, third printing','Publication 2005-149, PDF page 283',NULL,'75-44-5','Phosgene',NULL,'OSHA 61','Carbon oxychloride, Carbonyl chloride, Carbonyl dichloride, Chloroformyl chloride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 283.
Formula: COCl2
RTECS: SY5600000
IDLH: 2 ppm
Exposure limits: NIOSH REL: TWA 0.1 ppm (0.4 mg/m3) C 0.2 ppm (0.8 mg/m3) [15-minute] OSHA PEL: TWA 0.1 ppm (0.4 mg/m3)
Measurement methods: OSHA 61
Physical description: Colorless gas with a suffocating odor like musty hay. [Note: A fuming liquid below 47°F. Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Moisture, alkalis, ammonia, alcohols, copper [Note: Reacts slowly in water to form hydrochloric acid & carbon dioxide.]
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Irrit eyes; dry burning throat; vomit; cough, foamy sputum, dysp, chest pain, cyan; liquid: frostbite TO: Eyes, skin, resp sys
First aid: Eye: Irr immed (liquid) Skin: Water flush immed (liquid) Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','82577348917b179c0684fb5e08a634fb657a2540c76dfaf4883396c44610513e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0505-phosphine','Phosphine','September 2007, third printing','Publication 2005-149, PDF page 284',NULL,'7803-51-2','Phosphine',NULL,'OSHA 1003, ID180','Hydrogen phosphide, Phosphorated hydrogen, Phosphorus hydride, Phosphorus trihydride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 284.
Formula: PH3
RTECS: SY7525000
IDLH: 50 ppm
Exposure limits: NIOSH REL: TWA 0.3 ppm (0.4 mg/m3) ST 1 ppm (1 mg/m3) OSHA PEL†: TWA 0.3 ppm (0.4 mg/m3)
Measurement methods: OSHA 1003, ID180
Physical description: Colorless gas with a fish- or garlic-like odor. [pesticide] [Note: Shipped as a liquefied compressed gas. Pure compound is odorless.]
Incompatibilities and reactivities: Air, oxidizers, chlorine, acids, moisture, halogenated hydrocarbons, copper [Note: May ignite SPONTANEOUSLY on contact with air.]
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Nau, vomit, abdom pain, diarr; thirst; chest tight, dysp; musc pain, chills; stupor or syncope; pulm edema; liquid: frostbite TO: Resp sys
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ed23ed843fc9a1fdc376b2bc18e9dc712e5e0b42ed736a51f412443acb2d48ae',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0506-phosphoric-acid','Phosphoric acid','September 2007, third printing','Publication 2005-149, PDF page 284',NULL,'7664-38-2','Phosphoric acid',NULL,'NIOSH 7903 OSHA ID165SG','Orthophosphoric acid, Phosphoric acid (aqueous), White phosphoric acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 284.
Formula: H3PO4
RTECS: TB6300000
IDLH: 1000 mg/m3
Exposure limits: NIOSH REL: TWA 1 mg/m3 ST 3 mg/m3 OSHA PEL†: TWA 1 mg/m3
Measurement methods: NIOSH 7903 OSHA ID165SG
Physical description: Thick, colorless, odorless, crystalline solid. [Note: Often used in an aqueous solution.]
Incompatibilities and reactivities: Strong caustics, most metals [Note: Readily reacts with metals to form flammable hydrogen gas. DO NOT MIX WITH SOLUTIONS CONTAINING BLEACH OR AMMONIA.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; eye, skin, burns; derm TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush Immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','60f4614bf0467fbdd364813b4a4a3b1b40f22717f57e049a6b3e6204da03b96e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0507-phosphorus-yellow','Phosphorus (yellow)','September 2007, third printing','Publication 2005-149, PDF page 285',NULL,'7723-14-0','Phosphorus (yellow)',NULL,'NIOSH 7905','Elemental phosphorus, White phosphorus','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 285.
Formula: P4
RTECS: TH3500000
IDLH: 5 mg/m3
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 OSHA PEL: TWA 0.1 mg/m3
Measurement methods: NIOSH 7905
Physical description: White to yellow, soft, waxy solid with acrid fumes in air. [Note: Usually shipped or stored in water.]
Incompatibilities and reactivities: Air, oxidizers (including elemental sulfur & strong caustics), halogens [Note: Ignites SPONTANEOUSLY in moist air.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, resp tract; eye, skin burns; abdom pain, nau, jaun; anemia; cachexia; dental pain, salv, jaw pain, swell TO: Eyes, skin, resp sys, liver, kidneys, jaw, teeth, blood
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c47b94d95b43b7211e99270ecca2a6653dd5aa407ae148387a0e60314bffd416',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0508-phosphorus-oxychloride','Phosphorus oxychloride','September 2007, third printing','Publication 2005-149, PDF page 285',NULL,'10025-87-3','Phosphorus oxychloride',NULL,'None available','Phosphorus chloride, Phosphorus oxytrichloride, Phosphoryl chloride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 285.
Formula: POCl3
RTECS: TH4897000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.1 ppm (0.6 mg/m3) ST 0.5 ppm (3 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Clear, colorless to yellow, oily liquid with a pungent & musty odor. [Note: A solid below 34°F.]
Incompatibilities and reactivities: Water, combustible materials, carbon disulfide, dimethyl-formamide, metals (except nickel & lead) [Note: Decomposes in water to hydrochloric & phosphoric acids.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; eye, skin burns; dysp, cough, pulm edema; dizz, head, lass; abdom pain, nau, vomit; neph TO: Eyes, skin, resp sys, CNS, kidneys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','1682089fb9ab66794a47ce104824da52d9d61336bafc05cdebce99fc7c09e99e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0509-phosphorus-pentachloride','Phosphorus pentachloride','September 2007, third printing','Publication 2005-149, PDF page 286',NULL,'10026-13-8','Phosphorus pentachloride',NULL,'NIOSH S257 (II-5)','Pentachlorophosphorus, Phosphoric chloride, Phosphorus perchloride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 286.
Formula: PCl5
RTECS: TB6125000
IDLH: 70 mg/m3
Exposure limits: NIOSH REL: TWA 1 mg/m3 OSHA PEL: TWA 1 mg/m3
Measurement methods: NIOSH S257 (II-5)
Physical description: White to pale-yellow, crystalline solid with a pungent, unpleasant odor.
Incompatibilities and reactivities: Water, magnesium oxide, chemically-active metals such as sodium and potassium, alkalis, amines [Note: Hydrolyzes in water (even in humid air) to form hydrochloric acid & phosphoric acid. Corrosive to metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; bron; derm TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7b428fc6fd55f9aa9ceab8d1f4987626fa8e372e1a70f19375f263f8f4f9a9ba',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0510-phosphorus-pentasulfide','Phosphorus pentasulfide','September 2007, third printing','Publication 2005-149, PDF page 286',NULL,'1314-80-3','Phosphorus pentasulfide',NULL,'None available','Phosphorus persulfide, Phosphorus sulfide, Sulfur phosphide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 286.
Formula: P2S5/P4S10
RTECS: TH4375000
IDLH: 250 mg/m3
Exposure limits: NIOSH REL: TWA 1 mg/m3 ST 3 mg/m3 OSHA PEL†: TWA 1 mg/m3
Measurement methods: None available
Physical description: Greenish-gray to yellow, crystalline solid with an odor of rotten eggs.
Incompatibilities and reactivities: Water, alcohols, strong oxidizers, acids, alkalis [Note: Reacts with water to form hydrogen sulfide, sulfur dioxide, and phosphoric acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; apnea, coma, convuls; conj pain, lac, photo, kerato-conj, corn vesic; dizz; head; lass; irrity, insom; GI dist TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Dust off solid; water flush Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4dd8ed55d05152531bf058f0fe77f329cfa9a730e6504228b2a7ef79aded93cc',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0511-phosphorus-trichloride','Phosphorus trichloride','September 2007, third printing','Publication 2005-149, PDF page 287',NULL,'7719-12-2','Phosphorus trichloride',NULL,'NIOSH 6402','Phosphorus chloride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 287.
Formula: PCl3
RTECS: TH3675000
IDLH: 25 ppm
Exposure limits: NIOSH REL: TWA 0.2 ppm (1.5 mg/m3) ST 0.5 ppm (3 mg/m3) OSHA PEL†: TWA 0.5 ppm (3 mg/m3)
Measurement methods: NIOSH 6402
Physical description: Colorless to yellow, fuming liquid with an odor like hydrochloric acid.
Incompatibilities and reactivities: Water, chemically-active metals such as sodium & potassium, aluminum, strong nitric acid, acetic acid, organic matter [Note: Hydrolyzes in water to form hydrochloric acid and phosphoric acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; pulm edema; eye, skin burns TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','82320c7293404fdc5ac25e0ec3fd907b46ef041b77f908ff166eb892cdea3b8b',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0512-phthalic-anhydride','Phthalic anhydride','September 2007, third printing','Publication 2005-149, PDF page 287',NULL,'85-44-9','Phthalic anhydride',NULL,'NIOSH S179 (II-3) OSHA 90','1,2-Benzenedicarboxylic anhydride; PAN; Phthalic acid anhydride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 287.
Formula: C6H4(CO)2O
RTECS: TI3150000
IDLH: 60 mg/m3
Exposure limits: NIOSH REL: TWA 6 mg/m3 (1 ppm) OSHA PEL†: TWA 12 mg/m3 (2 ppm)
Measurement methods: NIOSH S179 (II-3) OSHA 90
Physical description: White solid (flake) or a clear, colorless, mobile liquid (molten) with a characteristic, acrid odor.
Incompatibilities and reactivities: Strong oxidizers, water [Note: Converted to phthalic acid in hot water.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; conj; nasal ulcer bleeding; bron, bronchial asthma; derm; in animals: liver, kidney damage TO: Eyes, skin, resp sys, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2561f5c87270b8c14e88b40264f64f8039a1f5cc7feff55a36375fff8b0def3a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0513-m-phthalodinitrile','m-Phthalodinitrile','September 2007, third printing','Publication 2005-149, PDF page 288',NULL,'626-17-5','m-Phthalodinitrile',NULL,'None available','1,3-Benzenedicarbonitrile; m-Dicyanobenzene; 1,3-Dicyanobenzene; Isophthalodinitrile; m-PDN','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 288.
Formula: C6H4(CN)2
RTECS: CZ1900000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL†: none
Measurement methods: None available
Physical description: Needle-like, colorless to white, crystalline, flaky solid with an almond-like odor.
Incompatibilities and reactivities: Strong oxidizers (e.g., chlorine, bromine, fluorine)
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Head, nau, conf; in animals: irrit eyes, skin TO: Eyes, skin, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3cc8d1d7d372511b2c4b3f7c57f06ed4df9b6bbdff8dcaba4aae37a28dec7b3e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0514-picloram','Picloram','September 2007, third printing','Publication 2005-149, PDF page 288',NULL,'1918-02-1','Picloram',NULL,'NIOSH 0500, 0600','4-Amino-3,5,6-trichloropicolinic acid; 4-Amino-3,5,6-trichloro-2-picolinic acid; ATCP; Tordon®','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 288.
Formula: C6H3Cl3O2N2
RTECS: TJ7525000
IDLH: N.D.
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: Colorless to white crystals with a chlorine-like odor. [herbicide]
Incompatibilities and reactivities: Hot concentrated alkali (hydrolyzes)
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; nau; in animals: liver, kidney changes TO: Eyes, skin, resp sys, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash Breath: Fresh air Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','dbc4abe3c7a0f0d46d34e31884ebb4d34d99bceef8bd76e654a976fdccb23c8c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0515-picric-acid','Picric acid','September 2007, third printing','Publication 2005-149, PDF page 289',NULL,'88-89-1','Picric acid',NULL,'NIOSH S228 (II-4)','Phenol trinitrate; 2,4,6-Trinitrophenol [Note: An OSHA Class A Explosive (1910.109).]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 289.
Formula: (NO2)3C6H2OH
RTECS: TJ7875000
IDLH: 75 mg/m3
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 ST 0.3 mg/m3 [skin] OSHA PEL: TWA 0.1 mg/m3 [skin]
Measurement methods: NIOSH S228 (II-4)
Physical description: Yellow, odorless solid. [Note: Usually used as an aqueous solution.]
Incompatibilities and reactivities: Copper, lead, zinc & other metals; salts; plaster; concrete; ammonia [Note: Corrosive to metals. An explosive mixture results when the aqueous solution crystallizes.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; sens derm; yellow-stained hair, skin; lass, myalgia, anuria, polyuria; bitter taste, GI dist; hepatitis, hema, album, neph TO: Eyes, skin, kidneys, liver, blood
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2edb41eea179a3e888de18c037bc3eb9e91396c2e55a1c2b7c72ea66b9d957bc',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0516-pindone','Pindone','September 2007, third printing','Publication 2005-149, PDF page 289',NULL,'83-26-1','Pindone',NULL,'None available','tert-Butyl valone; 1,3-Dioxo-2-pivaloy-lindane; Pival®; Pivalyl; 2-Pivalyl-1,3-indandione','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 289.
Formula: C9H5O2C(O)C(CH3)3
RTECS: NK6300000
IDLH: 100 mg/m3
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 OSHA PEL: TWA 0.1 mg/m3
Measurement methods: None available
Physical description: Bright-yellow powder with almost no odor. [rodenticide]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing SY: Epis, excess bleeding from minor cuts, bruises; smoky urine, black tarry stools; abdom, back pain TO: Blood prothrombin
First aid: Eye: Irr immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ce3fb7b7997a132ff83719e2eb79789768178df116d54cb27a5d61db998c0182',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0517-piperazine-dihydrochloride','Piperazine dihydrochloride','September 2007, third printing','Publication 2005-149, PDF page 290',NULL,'142-64-3','Piperazine dihydrochloride',NULL,'None available','Piperazine hydrochloride [Note: The monochloride, C4H10N2×HCl is also commercially available.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 290.
Formula: C4H10N2×2HCl
RTECS: TL4025000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL†: none
Measurement methods: None available
Physical description: White to cream-colored needles or powder.
Incompatibilities and reactivities: Water [Note: Slightly hygroscopic (i.e., absorbs moisture from the air).]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; skin burns, sens; asthma; GI upset, head, nau, vomit, inco, musc weak TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3e4532e8f955056ac09fcde8a09293ddcc04be9669f29b9fca63b5f9becebbcd',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0518-plaster-of-paris','Plaster of Paris','September 2007, third printing','Publication 2005-149, PDF page 290',NULL,'26499-65-0','Plaster of Paris',NULL,'NIOSH 0500, 0600','Calcium sulfate hemihydrate, Dried calcium sulfate, Gypsum hemihydrate, Hemihydrate gypsum [Note: Plaster of Paris is the hemihydrate form of Calcium Sulfate & Gypsum is the dihydrate form.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 290.
Formula: CaSO4•0.5H2O
RTECS: TP0700000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: White or yellowish, finely divided, odorless powder.
Incompatibilities and reactivities: Moisture, water [Note: Hygroscopic (i.e., absorbs moisture from the air). Reacts with water to form Gypsum.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb, resp sys; cough TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','927c54f9a7fd908a252e9b685d6e2c70340aa77e8b2e19cd9f129b7d283760a8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0519-platinum','Platinum','September 2007, third printing','Publication 2005-149, PDF page 291',NULL,'7440-06-4','Platinum',NULL,'NIOSH 7300, 7303 OSHA ID121, ID130SG','Platinum black, Platinum metal, Platinum sponge','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 291.
Formula: Pt
RTECS: TP2160000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 7300, 7303 OSHA ID121, ID130SG
Physical description: Silvery, whitish-gray, malleable, ductile metal.
Incompatibilities and reactivities: Aluminum, acetone, arsenic, ethane, hydrazine, hydrogen peroxide, lithium, phosphorus, selenium, tellurium, various fluorides
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit skin, resp sys; derm TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9f7348d0601590faf807c3904a697deb6ad26db4123a6a90b042e6caeb1df0b8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0520-platinum-soluble-salts-as-pt','Platinum (soluble salts, as Pt)','September 2007, third printing','Publication 2005-149, PDF page 291',NULL,NULL,'Platinum (soluble salts, as Pt)',NULL,'NIOSH 7300, 7303, S191 (II-7)','Synonyms vary depending upon the specific soluble platinum salt.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 291.
IDLH: 4 mg/m3 (as Pt)
Exposure limits: NIOSH REL: TWA 0.002 mg/m3 OSHA PEL: TWA 0.002 mg/m3
Measurement methods: NIOSH 7300, 7303, S191 (II-7)
Physical description: Appearance and odor vary depending upon the specific soluble platinum salt.
Incompatibilities and reactivities: Varies
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose; cough, dysp, wheez, cyan; derm, sens skin; lymphocytosis TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','98baf9dbc0d9963015b4ae13f75d8eb5ae8cbc663d1a7b60f6afa4a57488cf9c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0521-portland-cement','Portland cement','September 2007, third printing','Publication 2005-149, PDF page 292',NULL,'65997-15-1','Portland cement',NULL,'NIOSH 0500 OSHA ID207','Cement, Hydraulic cement, Portland cement silicate [Note: A class of hydraulic cements containing tri- and dicalcium silicate in addition to alumina, tricalcium aluminate, and iron oxide.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 292.
RTECS: VV8770000
IDLH: 5000 mg/m3
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL†: TWA 50 mppcf
Measurement methods: NIOSH 0500 OSHA ID207
Physical description: Gray, odorless powder.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose; cough, expectoration; exertional dysp, wheez, chronic bron; derm TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Fresh air Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e9ce894ed907fc0c5d177709bdd7ece1ede043e1e2c7db100b5dcdf6a3fcbccc',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0522-potassium-cyanide-as-cn','Potassium cyanide (as CN)','September 2007, third printing','Publication 2005-149, PDF page 292',NULL,'151-50-8','Potassium cyanide (as CN)',NULL,'NIOSH 6010, 7904','Potassium salt of hydrocyanic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 292.
Formula: KCN
RTECS: TS8750000
IDLH: 25 mg/m3 (as CN)
Exposure limits: NIOSH REL*: C 5 mg/m3 (4.7 ppm) [10-minute] OSHA PEL*: TWA 5 mg/m3 [*Note: The REL and PEL also apply to other cyanides (as CN) except Hydrogen cyanide.]
Measurement methods: NIOSH 6010, 7904
Physical description: White, granular or crystalline solid with a faint, almond-like odor.
Incompatibilities and reactivities: Strong oxidizers (such as acids, acid salts, chlorates & nitrates) [Note: Absorbs moisture from the air forming a syrup.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, upper resp sys; asphy; lass, head, conf; nau, vomit; incr resp rate, slow gasping respiration; thyroid, blood changes TO: Eyes, skin, resp sys, CVS, CNS, thyroid, blood
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','32859285508e6e3a4809043a4269ea3d477203e1a2e6a4cdc571c1ba3fe47109',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0523-potassium-hydroxide','Potassium hydroxide','September 2007, third printing','Publication 2005-149, PDF page 293',NULL,'1310-58-3','Potassium hydroxide',NULL,'NIOSH 7401','Caustic potash, Lye, Potassium hydrate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 293.
Formula: KOH
RTECS: TT2100000
IDLH: N.D.
Exposure limits: NIOSH REL: C 2 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 7401
Physical description: Odorless, white or slightly yellow lumps, rods, flakes, sticks, or pellets. [Note: May be used as an aqueous solution.]
Incompatibilities and reactivities: Acids, water, metals (when wet), halogenated hydrocarbons, maleic anhydride [Note: Heat is generated if KOH comes in contact with H2O & CO2 from the air.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; cough, sneez; eye, skin burns; vomit, diarr TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e96a9eecd9fcad75f1039ef96b833ef4e658e8110b8d6a73b6c4da9a7dfd55e7',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0524-propane','Propane','September 2007, third printing','Publication 2005-149, PDF page 293',NULL,'74-98-6','Propane',NULL,'NIOSH S87 (II-2) OSHA PV2077','Bottled gas, Dimethyl methane, n-Propane, Propyl hydride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 293.
Formula: CH3CH2CH3
RTECS: TX2275000
IDLH: 2100 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 1000 ppm (1800 mg/m3) OSHA PEL: TWA 1000 ppm (1800 mg/m3)
Measurement methods: NIOSH S87 (II-2) OSHA PV2077
Physical description: Colorless, odorless gas. [Note: A foul-smelling odorant is often added when used for fuel purposes. Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Dizz, conf, excitation, asphy; liquid: frostbite TO: CNS
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','1d67b5afb2a16c2259878936a4a0745d749b8384a3d8c1514e4793d52f817636',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0525-propane-sultone','Propane sultone','September 2007, third printing','Publication 2005-149, PDF page 294',NULL,'1120-71-4','Propane sultone',NULL,'None available','3-Hydroxy-1-propanesulphonic acid sultone; 1,3-Propane sultone','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 294.
Formula: C3H6O3S
RTECS: RP5425000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: none
Measurement methods: None available
Physical description: White, crystalline solid or a colorless liquid (above 86°F). [Note: Releases a foul odor as it melts.]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; [carc] TO: Eyes, skin, resp sys [in animals: skin tumors, leukemia, gliomas]
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','08e4cd592a6f478435bc3ffd1a5c06372375f0561e88b300c6ed61097404a116',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0526-1-propanethiol','1-Propanethiol','September 2007, third printing','Publication 2005-149, PDF page 294',NULL,'107-03-9','1-Propanethiol',NULL,'None available','3-Mercaptopropane, Propane-1-thiol, Propyl mercaptan, n-Propyl mercaptan','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 294.
Formula: CH3CH2CH2SH
RTECS: TZ7300000
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.5 ppm (1.6 mg/m3) [15-minute] OSHA PEL: none
Measurement methods: None available
Physical description: Colorless liquid with an offensive, cabbage-like odor.
Incompatibilities and reactivities: Oxidizers, reducing agents, strong acids & bases, alkali metals, calcium hypochlorite
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat, resp sys; head, nau, dizz, cyan; in animals: liver, kidney damage TO: Eyes, skin, resp sys, CNS, blood, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7e671ecbcb28cd10c0facf1afd94cd3ac43aac80b060a9cd54c0201a9e063a8c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0527-propargyl-alcohol','Propargyl alcohol','September 2007, third printing','Publication 2005-149, PDF page 295',NULL,'107-19-7','Propargyl alcohol',NULL,'OSHA 97','1-Propyn-3-ol; 2-Propyn-1-ol; 2-Propynyl alcohol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 295.
Formula: C3H3OH
RTECS: UK5075000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1 ppm (2 mg/m3) [skin] OSHA PEL†: none
Measurement methods: OSHA 97
Physical description: Colorless to straw-colored liquid with a mild, geranium odor.
Incompatibilities and reactivities: Phosphorus pentoxide, oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit skin, muc memb; CNS depres; in animals: liver, kidney damage TO: Skin, resp sys, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7335c45f8274a24b2be7de55eb06c840d5b561aa78add9242352681b0d554678',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0528-propiolactone','β-Propiolactone','September 2007, third printing','Publication 2005-149, PDF page 295',NULL,'57-57-8','β-Propiolactone',NULL,'None available','BPL; Hydroacrylic acid, β-lactone; 3-Hydroxy-β-lactone; 3-Hydroxy-propionic acid; β-Lactone; 2-Oxetanone; 3-Propiolactone','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 295.
Formula: C3H4O2
RTECS: RQ7350000
IDLH: Ca [N.D]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: [1910.1013] See Appendix B
Measurement methods: None available
Physical description: Colorless liquid with a slightly sweet odor.
Incompatibilities and reactivities: Acetates, halogens, thiocyanates, thiosulfates [Note: May polymerize upon storage.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Skin irrit, blistering, burns; corn opac; frequent urination; dysuria; hema; [carc] TO: Kidneys, skin, lungs, eyes [in animals: tumors of the liver, skin & stomach]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bc75794543380e4f256424f01e119990a9033bbc271f042b2b6ce6ea9dab8641',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0529-propionic-acid','Propionic acid','September 2007, third printing','Publication 2005-149, PDF page 296',NULL,'79-09-4','Propionic acid',NULL,'None available','Carboxyethane, Ethanecarboxylic acid, Ethylformic acid, Metacetonic acid, Methyl acetic acid, Propanoic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 296.
Formula: CH3CH2COOH
RTECS: UE5950000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 ppm (30 mg/m3) ST 15 ppm (45 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless, oily liquid with a pungent, disagreeable, rancid odor. [Note: A solid below 5°F.]
Incompatibilities and reactivities: Alkalis, strong oxidizers (e.g., chromium trioxide) [Note: Corrosive to steel.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; blurred vision, corn burns; skin burns; abdom pain, nau, vomit TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3b3a93cba77dca53f8791ba07244493b65e91a7786c7aa99645b45047b1be9d5',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0530-propionitrile','Propionitrile','September 2007, third printing','Publication 2005-149, PDF page 296',NULL,'107-12-0','Propionitrile',NULL,'NIOSH 1606 (adapt)','Cyanoethane, Ethyl cyanide, Propanenitrile, Propionic nitrile, Propiononitrile','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 296.
Formula: CH3CH2CN
RTECS: UF9625000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 6 ppm (14 mg/m3) OSHA PEL: none
Measurement methods: NIOSH 1606 (adapt)
Physical description: Colorless liquid with a pleasant, sweetish, ethereal odor. [Note: Forms cyanide in the body.]
Incompatibilities and reactivities: Strong oxidizers & reducing agents, strong acids & bases [Note: Hydrogen cyanide is produced when propionitrile is heated to decomposition.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; nau, vomit; chest pain; lass; stupor, convuls; in animals: liver, kidney damage TO: Eyes, skin, resp sys, CVS, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ec19d5d5f55dba92b9320cdf538ab32197cd8f6303f98170af3550d1637dbb2d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0531-propoxur','Propoxur','September 2007, third printing','Publication 2005-149, PDF page 297',NULL,'114-26-1','Propoxur',NULL,'NIOSH 5601 OSHA PV2007','Aprocarb®, o-Isopropoxyphenyl-N-methylcarbamate, N-Methyl-2-isopropoxyphenyl-carbamate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 297.
Formula: CH3NHCOOC6H4OCH(CH3)2
RTECS: FC3150000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.5 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 5601 OSHA PV2007
Physical description: White to tan, crystalline powder with a faint, characteristic odor. [insecticide]
Incompatibilities and reactivities: Strong oxidizers, alkalis [Note: Emits highly toxic methyl isocyanate fumes when heated to decomposition.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Miosis, blurred vision; sweat, salv; abdom cramps, nau, diarr, vomit; head, lass, musc twitch TO: CNS, liver, kidneys, GI tract, blood chol
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','53c88080c17db0b72ab69141b1aaaafff113263e7241a50b42f9f746d2bc6c28',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0532-n-propyl-acetate','n-Propyl acetate','September 2007, third printing','Publication 2005-149, PDF page 297',NULL,'109-60-4','n-Propyl acetate',NULL,'NIOSH 1450 OSHA 7','Propylacetate, n-Propyl ester of acetic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 297.
Formula: CH3COOCH2CH2CH3
RTECS: AJ3675000
IDLH: 1700 ppm
Exposure limits: NIOSH REL: TWA 200 ppm (840 mg/m3) ST 250 ppm (1050 mg/m3) OSHA PEL†: TWA 200 ppm (840 mg/m3)
Measurement methods: NIOSH 1450 OSHA 7
Physical description: Colorless liquid with a mild, fruity odor.
Incompatibilities and reactivities: Nitrates; strong oxidizers, alkalis & acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: irrit eyes, nose, throat; narco; derm TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','97c9ec275ad81a7e43ea4a44a9ada7acf5cd976620a214d8453c101c1000a9e7',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0533-n-propyl-alcohol','n-Propyl alcohol','September 2007, third printing','Publication 2005-149, PDF page 298',NULL,'71-23-8','n-Propyl alcohol',NULL,'NIOSH 1401, 1405 OSHA 7','Ethyl carbinol, 1-Propanol, n-Propanol, Propyl alcohol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 298.
Formula: CH3CH2CH2OH
RTECS: UH8225000
IDLH: 800 ppm
Exposure limits: NIOSH REL: TWA 200 ppm (500 mg/m3) [skin] ST 250 ppm (625 mg/m3) OSHA PEL†: TWA 200 ppm (500 mg/m3)
Measurement methods: NIOSH 1401, 1405 OSHA 7
Physical description: Colorless liquid with a mild, alcohol-like odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose, throat; dry cracking skin; drow, head; ataxia, GI pain; abdom cramps, nau, vomit, diarr; in animals: narco TO: Eyes, skin, resp sys, GI tract, CNS
First aid: Eye: Irr immed Skin: Water flush Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9c875542ac08a9ec31b3b9500d09155839f052b0dad28c4304513b537520143a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0534-propylene-dichloride','Propylene dichloride','September 2007, third printing','Publication 2005-149, PDF page 298',NULL,'78-87-5','Propylene dichloride',NULL,'NIOSH 1013 OSHA 7','Dichloro-1,2-propane; 1,2-Dichloropropane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 298.
Formula: CH3CHClCH2Cl
RTECS: TX9625000
IDLH: Ca [400 ppm]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL†: TWA 75 ppm (350 mg/m3)
Measurement methods: NIOSH 1013 OSHA 7
Physical description: Colorless liquid with a chloroform-like odor. [pesticide]
Incompatibilities and reactivities: Strong oxidizers, strong acids, active metals
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; drow, dizz; liver, kidney damage; in animals: CNS depres; [carc] TO: Eyes, skin, resp sys, liver, kidneys, CNS [in animals: liver & mammary gland tumors]
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','441bb0d4e4de0b226f0b3b6a6fef78eb057403ce1efff824d9f8896aa7c3532a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0535-propylene-glycol-dinitrate','Propylene glycol dinitrate','September 2007, third printing','Publication 2005-149, PDF page 299',NULL,'6423-43-4','Propylene glycol dinitrate',NULL,'None available','PGDN; Propylene glycol-1,2-dinitrate; 1,2-Propylene glycol dinitrate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 299.
Formula: CH3CNO2OHCHNO2OH
RTECS: TY6300000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.05 ppm (0.3 mg/m3) [skin] OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless liquid with a disagreeable odor. [Note: A solid below 18°F.]
Incompatibilities and reactivities: Ammonia compounds, amines, oxidizers, reducing agents, combustible materials [Note: Similar to Ethylene glycol dinitrate in explosion potential.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes; conj; methemo; head, impaired balance, vis dist; in animals: liver, kidney damage TO: Eyes, CNS, blood, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bac8d94c1df64b3f609beaf7ef18b9786fc907267674fce7b45ee06c6316cf11',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0536-propylene-glycol-monomethyl-ether','Propylene glycol monomethyl ether','September 2007, third printing','Publication 2005-149, PDF page 299',NULL,'107-98-2','Propylene glycol monomethyl ether',NULL,'NIOSH 2554 OSHA 99','Dowtherm® 209, 1-Methoxy-2-hydroxypropane, 1-Methoxy-2-propanol, 2-Methoxy-1-methylethanol, Propylene glycol methyl ether','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 299.
Formula: CH3OCH2CHOHCH3
RTECS: UB7700000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 100 ppm (360 mg/m3) ST 150 ppm (540 mg/m3) OSHA PEL†: none
Measurement methods: NIOSH 2554 OSHA 99
Physical description: Clear, colorless liquid with a mild, ethereal odor.
Incompatibilities and reactivities: Oxidizers, strong acids [Note: Hygroscopic (i.e., absorbs moisture from air). May slowly form reactive peroxides during prolonged storage.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; head, nau, dizz, drow, inco; vomit, diarr TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Water wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','09944496054719c2832201d04137bf944bebd695f07705b4f25271405d358b2f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0537-propylene-imine','Propylene imine','September 2007, third printing','Publication 2005-149, PDF page 300',NULL,'75-55-8','Propylene imine',NULL,'None available','2-Methylaziridine, 2-Methylethyleneimine, Propyleneimine, Propylene imine (inhibited), Propylenimine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 300.
Formula: C3H7N
RTECS: CM8050000
IDLH: Ca [100 ppm]
Exposure limits: NIOSH REL: Ca TWA 2 ppm (5 mg/m3) [skin] See Appendix A OSHA PEL: TWA 2 ppm (5 mg/m3) [skin]
Measurement methods: None available
Physical description: Colorless, oily liquid with an ammonia-like odor.
Incompatibilities and reactivities: Acids, strong oxidizers, water, carbonyl compounds, quinones, sulfonyl halides [Note: Subject to violent polymerization in contact with acids. Hydrolyzes in water to form methylethanolamine.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Eye, skin burns; [carc] TO: Eyes, skin [in animals: nasal tumors]
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bc4a4c05286d9d3062077000c645f7354010b53ef56c8804a82654601a9650a7',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0538-propylene-oxide','Propylene oxide','September 2007, third printing','Publication 2005-149, PDF page 300',NULL,'75-56-9','Propylene oxide',NULL,'NIOSH 1612 OSHA 88','1,2-Epoxy propane; Methyl ethylene oxide; Methyloxirane; Propene oxide; 1,2-Propylene oxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 300.
Formula: C3H6O
RTECS: TZ2975000
IDLH: Ca [400 ppm]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL†: TWA 100 ppm (240 mg/m3)
Measurement methods: NIOSH 1612 OSHA 88
Physical description: Colorless liquid with a benzene-like odor. [Note: A gas above 94°F.]
Incompatibilities and reactivities: Anhydrous chlorides of iron, tin, and aluminum; peroxides of iron and aluminum; alkali metal hydroxides; iron; strong acids, caustics & peroxides [Note: Polymerization may occur due to high temperatures or contamination with alkalis, aqueous acids, amines & acidic alcohols.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; skin blisters, burns; [carc] TO: Eyes, skin, resp sys [in animals: nasal tumors]
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','58558cd816af946bf323008e7abe8837e8d2952cc36753733b35a437d3d57198',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0539-n-propyl-nitrate','n-Propyl nitrate','September 2007, third printing','Publication 2005-149, PDF page 301',NULL,'627-13-4','n-Propyl nitrate',NULL,'NIOSH S227 (II-3) OSHA 7','Propyl ester of nitric acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 301.
Formula: CH3CH2CH2ONO2
RTECS: UK0350000
IDLH: 500 ppm
Exposure limits: NIOSH REL: TWA 25 ppm (105 mg/m3) ST 40 ppm (170 mg/m3) OSHA PEL†: TWA 25 ppm (110 mg/m3)
Measurement methods: NIOSH S227 (II-3) OSHA 7
Physical description: Colorless to straw-colored liquid with an ether-like odor.
Incompatibilities and reactivities: Strong oxidizers, combustible materials [Note: Forms explosive mixtures with combustible materials.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: irrit eyes, skin; methemo, anoxia, cyan; dysp, lass, dizz, head TO: Eyes, skin, blood
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0f60b118a4564556688fcdda0c37f24cbf6c4db6803cb9469fea173b37901a1c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0540-pyrethrum','Pyrethrum','September 2007, third printing','Publication 2005-149, PDF page 301',NULL,'8003-34-7','Pyrethrum',NULL,'NIOSH 5008 OSHA 70','Cinerin I or II, Jasmolin I or II, Pyrethrin I or II, Pyrethrum I or II [Note: Pyrethrum is a variable mixture of Cinerin, Jasmolin, and Pyrethrin.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 301.
Formula: C20H28O3/C21H28O5/C21H30O3/ C22H30O5/C21H28O3/C22H28O5
RTECS: UR4200000
IDLH: 5000 mg/m3
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL: TWA 5 mg/m3
Measurement methods: NIOSH 5008 OSHA 70
Physical description: Brown, viscous oil or solid. [insecticide]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Erythema, derm, papules, pruritus, rhin; sneez; asthma TO: Resp sys, skin, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','917aa55f590b5f697531d1d8c514c17b7c00bcc68584710b127855f9dbf6b976',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0541-pyridine','Pyridine','September 2007, third printing','Publication 2005-149, PDF page 302',NULL,'110-86-1','Pyridine',NULL,'NIOSH 1613 OSHA 7','Azabenzene, Azine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 302.
Formula: C5H5N
RTECS: UR8400000
IDLH: 1000 ppm
Exposure limits: NIOSH REL: TWA 5 ppm (15 mg/m3) OSHA PEL: TWA 5 ppm (15 mg/m3)
Measurement methods: NIOSH 1613 OSHA 7
Physical description: Colorless to yellow liquid with a nauseating, fish-like odor.
Incompatibilities and reactivities: Strong oxidizers, strong acids
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes; head, anxi, dizz, insom; nau, anor; derm; liver, kidney damage TO: Eyes, skin, CNS, liver, kidneys, GI tract,
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','073a54c850aa104edf008f8de7bbe6ed90e3af53845bddf15e4ad284f941c110',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0542-quinone','Quinone','September 2007, third printing','Publication 2005-149, PDF page 302',NULL,'106-51-4','Quinone',NULL,'NIOSH S181 (II-4)','1,4-Benzoquinone; p-Benzoquinone; 1,4-Cyclohexadiene dioxide; p-Quinone','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 302.
Formula: OC6H4O
RTECS: DK2625000
IDLH: 100 mg/m3
Exposure limits: NIOSH REL: TWA 0.4 mg/m3 (0.1 ppm) OSHA PEL: TWA 0.4 mg/m3 (0.1 ppm)
Measurement methods: NIOSH S181 (II-4)
Physical description: Pale-yellow solid with an acrid, chlorine-like odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Eye irrit, conj; kera; skin irrit TO: Eyes, skin
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5d2ee8764092ceb26b3b5594860b0674f1dba6e08860ba06fb0ad81f23837087',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0543-resorcinol','Resorcinol','September 2007, third printing','Publication 2005-149, PDF page 303',NULL,'108-46-3','Resorcinol',NULL,NULL,'1,3-Benzenediol; m-Benzenediol; 1,3-Dihydroxybenzene; m-Dihydroxybenzene; 3-Hydroxyphenol; m-Hydroxyphenol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 303.
Formula: C6H4(OH)2
RTECS: VG9625000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 ppm (45 mg/m3) ST 20 ppm (90 mg/m3) OSHA PEL†: none
Physical description: White needles, plates, crystals, flakes, or powder with a faint odor. [Note: Turns pink on exposure to air or light, or contact with iron.] Measurement Methods (see Table 1): NIOSH 5701 OSHA PV2053
Incompatibilities and reactivities: Acetanilide, albumin, alkalis, antipyrine, camphor, ferric salts, menthol, spirit nitrous ether, strong oxidizers & bases [Note: Hygroscopic (i.e., absorbs moisture from the air).]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat, upper resp sys; methemo; cyan, convuls; restless, bluish skin, incr heart rate, dysp; dizz, drow, hypothermia, hema; spleen, kidney, liver changes; derm TO: Eyes, skin, resp sys, CVS, CNS, blood, spleen, liver, kidneys
First aid: Eye: Irr immed Skin: Water wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e6f3142eacd95071ab52ae49702637953263fe9423efa2da7c1b7e843c65e5d5',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0544-rhodium-metal-fume-and-insoluble-compounds-as-rh','Rhodium (metal fume and insoluble compounds, as Rh)','September 2007, third printing','Publication 2005-149, PDF page 303',NULL,'7440-16-6','Rhodium (metal fume and insoluble compounds, as Rh)',NULL,'NIOSH S188 (II-3)','Rhodium metal: Elemental rhodium Synonyms of other insoluble rhodium compounds vary depending upon the specific compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 303.
Formula: Rh (metal)
RTECS: VI9069000
IDLH: 100 mg/m3 (as Rh)
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 OSHA PEL: TWA 0.1 mg/m3
Measurement methods: NIOSH S188 (II-3)
Physical description: Metal: White, hard, ductile, malleable solid with a bluish-gray luster.
Incompatibilities and reactivities: Chlorine trifluoride, oxygen difluoride
Exposure routes, symptoms, and target organs: ER: Inh SY: Possible resp sens TO: Resp sys
First aid: Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3e749b4b393fb1bb289aa0eddbabb7377ef376d6e0691bb2422e007f090fcfca',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0545-rhodium-soluble-compounds-as-rh','Rhodium (soluble compounds, as Rh)','September 2007, third printing','Publication 2005-149, PDF page 304',NULL,NULL,'Rhodium (soluble compounds, as Rh)',NULL,'NIOSH S189 (II-3)','Synonyms vary depending upon the specific soluble rhodium compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 304.
IDLH: 2 mg/m3 (as Rh)
Exposure limits: NIOSH REL: TWA 0.001 mg/m3 OSHA PEL: TWA 0.001 mg/m3
Measurement methods: NIOSH S189 (II-3)
Physical description: Appearance and odor vary depending upon the specific soluble rhodium compound.
Incompatibilities and reactivities: Varies
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: irrit eyes; CNS damage TO: Eyes, CNS
First aid: Eye: Irr immed Skin: Water flush Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','45a0cc953e4aca25d3197cdab5d70ff12e5829bee204dadfdfbbe66c923077ae',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0546-ronnel','Ronnel','September 2007, third printing','Publication 2005-149, PDF page 304',NULL,'299-84-3','Ronnel',NULL,'NIOSH 5600 OSHA PV2054','O,O-Dimethyl O-(2,4,5-trichlorophenyl) phosphorothioate; Fenchlorophos','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 304.
Formula: (CH3O)2P(S)OC6H2Cl3
RTECS: TG0525000
IDLH: 300 mg/m3
Exposure limits: NIOSH REL: TWA 10 mg/m3 OSHA PEL†: TWA 15 mg/m3
Measurement methods: NIOSH 5600 OSHA PV2054
Physical description: White to light-tan, crystalline solid. [insecticide] [Note: A liquid above 106°F.]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: irrit eyes; chol inhibition; liver, kidney damage TO: Eyes, liver, kidneys, blood plasma
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9f10a77f746dec0554d47bc30ea489f23b7d96ec1488d877c23be38d8de7ce51',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0547-rosin-core-solder-pyrolysis-products-as-formaldehyde','Rosin core solder, pyrolysis products (as formaldehyde)','September 2007, third printing','Publication 2005-149, PDF page 305',NULL,NULL,'Rosin core solder, pyrolysis products (as formaldehyde)',NULL,'NIOSH 2541, 3500','Rosin flux pyrolysis products, Rosin core soldering flux pyrolysis products','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 305.
IDLH: N.D.
Exposure limits: NIOSH REL*: TWA 0.1 mg/m3 [*Note: ”Ca” in the presence of formaldehyde, acetaldehyde, or malonaldehyde. See Appendices A & C (Aldehydes).] OSHA PEL†: none
Measurement methods: NIOSH 2541, 3500
Physical description: Pyrolysis products of rosin core solder include acetone, aliphatic aldehydes, methyl alcohol, methane, ethane, various abietic acids (the major components of rosin), CO & CO2.
Incompatibilities and reactivities: Varies
Exposure routes, symptoms, and target organs: ER: Inh SY: Irrit eyes, nose, throat, upper resp sys [carc (in the presence of Formaldehyde, Acetaldehyde, or Malonaldehyde)] TO: Eyes, resp sys [nasal cancer; thyroid gland tumors in animals (in the presence of Formaldehyde, Acetaldehyde, or Malonaldehyde)]
First aid: Eye: Irr immed Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e3c24e9c80519be56fd5f97339ac5eed20c8ed718c725cab7b68aaf5b9cf5cd8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0548-rotenone','Rotenone','September 2007, third printing','Publication 2005-149, PDF page 305',NULL,'83-79-4','Rotenone',NULL,'NIOSH 5007','1,2,12,12a-Tetrahydro-8,9-dimethoxy-2-(1-methylethenyl)-[1]benzopyrano[3,4-b]furo[2,3-h][1]benzopyran-6(6aH)-one','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 305.
Formula: C23H22O6
RTECS: DJ2800000
IDLH: 2500 mg/m3
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL: TWA 5 mg/m3
Measurement methods: NIOSH 5007
Physical description: Colorless to red, odorless, crystalline solid. [insecticide]
Incompatibilities and reactivities: Strong oxidizers, alkalis
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; numb muc memb; nau, vomit, abdom pain; musc tremor, inco, clonic convuls, stupor TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d9068f2e80138f7c0e6e053b8efc4b476252b1dc6424dc4ccaddc1602f118f48',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0549-rouge','Rouge','September 2007, third printing','Publication 2005-149, PDF page 306',NULL,'1309-37-1','Rouge',NULL,'NIOSH 0500, 0600','Iron(III)oxide, Iron oxide red, Red iron oxide, Red oxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 306.
Formula: Fe2O3
RTECS: NO7400000
IDLH: N.D.
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: A fine, red powder of ferric oxide. [Note: Usually used in cake form or impregnated in paper or cloth.]
Incompatibilities and reactivities: Calcium hypochlorite, carbon monoxide, hydrogen peroxide
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, resp sys TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','970dccac61843724e0129557aada15486b697b987b958ad279d6621c0f609005',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0550-selenium','Selenium','September 2007, third printing','Publication 2005-149, PDF page 306',NULL,'7782-49-2','Selenium',NULL,'NIOSH 7300, 7301, 7303, 9102, S190 (II-7) OSHA ID121','Elemental selenium, Selenium alloy','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 306.
Formula: Se
RTECS: VS7700000
IDLH: 1 mg/m3 (as Se)
Exposure limits: NIOSH REL*: TWA 0.2 mg/m3 OSHA PEL*: TWA 0.2 mg/m3 [*Note: The REL and PEL also apply to other selenium compounds (as Se) except Selenium hexafluoride.]
Measurement methods: NIOSH 7300, 7301, 7303, 9102, S190 (II-7) OSHA ID121
Physical description: Amorphous or crystalline, red to gray solid. [Note: Occurs as an impurity in most sulfide ores.]
Incompatibilities and reactivities: Acids, strong oxidizers, chromium trioxide, potassium bromate, cadmium
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; vis dist; head; chills, fever; dysp, bron; metallic taste, garlic breath, GI dist; derm; eye, skin burns; in animals: anemia; liver nec, cirr; kidney, spleen damage TO: Eyes, skin, resp sys, liver, kidneys, blood, spleen
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0782e5aa1b5951c7b00ff50dee42ab6600b2d3f01c8f5ee0f79b04ecae9dbc34',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0551-selenium-hexafluoride','Selenium hexafluoride','September 2007, third printing','Publication 2005-149, PDF page 307',NULL,'7783-79-1','Selenium hexafluoride',NULL,'None available','Selenium fluoride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 307.
Formula: SeF6
RTECS: VS9450000
IDLH: 2 ppm
Exposure limits: NIOSH REL: TWA 0.05 ppm OSHA PEL: TWA 0.05 ppm (0.4 mg/m3)
Measurement methods: None available
Physical description: Colorless gas.
Incompatibilities and reactivities: Water [Note: Hydrolyzes very slowly in cold water.]
Exposure routes, symptoms, and target organs: ER: Inh SY: In animals: pulm irrit, edema TO: Resp sys
First aid: Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','33aee91a77fc1a048ef0a3e30439307d3bd80616e576074e6dc8fd7de5ead044',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0552-silica-amorphous','Silica, amorphous','September 2007, third printing','Publication 2005-149, PDF page 307',NULL,'7631-86-9','Silica, amorphous',NULL,'NIOSH 7501','Diatomaceous earth, Diatomaceous silica, Diatomite, Precipitated amorphous silica, Silica gel, Silicon dioxide (amorphous)','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 307.
Formula: SiO2
RTECS: VV7310000
IDLH: 3000 mg/m3
Exposure limits: NIOSH REL: TWA 6 mg/m3 OSHA PEL†: TWA 20 mppcf [(80 mg/m3)/%SiO2]
Measurement methods: NIOSH 7501
Physical description: Transparent to gray, odorless powder. [Note: Amorphous silica is the non-crystalline form of SiO2.]
Incompatibilities and reactivities: Fluorine, oxygen difluoride, chlorine trifluoride
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, pneumoconiosis TO: Eyes, resp sys
First aid: Eye: Irr immed Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e9764b2de76edb803226018a4fdc5fbe58773654c3dbab499d912e8e87fa9c31',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0553-silica-crystalline-as-respirable-dust','Silica, crystalline (as respirable dust)','September 2007, third printing','Publication 2005-149, PDF page 308',NULL,'14808-60-7','Silica, crystalline (as respirable dust)',NULL,'NIOSH 7500, 7601, 7602 OSHA ID142','Cristobalite, Quartz, Tridymite, Tripoli','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 308.
Formula: SiO2
RTECS: VV7330000
IDLH: Ca [25 mg/m3 (cristobalite, tridymite); 50 mg/m3 (quartz, tripoli)]
Exposure limits: NIOSH REL: Ca TWA 0.05 mg/m3 See Appendix A OSHA PEL†: See Appendix C (Mineral Dusts)
Measurement methods: NIOSH 7500, 7601, 7602 OSHA ID142
Physical description: Colorless, odorless solid. [Note: A component of many mineral dusts.]
Incompatibilities and reactivities: Powerful oxidizers: fluorine, chlorine trifluoride, manganese trioxide, oxygen difluoride, hydrogen peroxide, etc.; acetylene; ammonia
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Cough, dysp, wheez; decr pulm func, progressive resp symptoms (silicosis); irrit eyes; [carc] TO: Eyes, resp sys [in animals: lung cancer]
First aid: Eye: Irr immed Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3f53b0d5207d92465d62b8234bfe6a4f8c5a1766fe735332fbdc848ea243fca8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0554-silicon','Silicon','September 2007, third printing','Publication 2005-149, PDF page 308',NULL,'7440-21-3','Silicon',NULL,'NIOSH 0500, 0600','Elemental silicon [Note: Does not occur free in nature, but is found in silicon dioxide (silica) & in various silicates.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 308.
Formula: Si
RTECS: VW0400000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: Black to gray, lustrous, needle-like crystals. [Note: The amorphous form is a dark-brown powder.]
Incompatibilities and reactivities: Chlorine, fluorine, oxidizers, calcium, cesium carbide, alkaline carbonates
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; cough TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Breath: Fresh air Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','77c3baf232d8737f76f7c1303e986e9a0dc8be31d56e2b05e6a626747de0390a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0555-silicon-carbide','Silicon carbide','September 2007, third printing','Publication 2005-149, PDF page 309',NULL,'409-21-2','Silicon carbide',NULL,'NIOSH 0500, 0600','Carbon silicide, Carborundum®, Silicon monocarbide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 309.
Formula: SiC
RTECS: VW0450000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: Yellow to green to bluish-black, iridescent crystals.
Incompatibilities and reactivities: None reported [Note: Sublimes with decomposition at 4892°F.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; cough TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Breath: Fresh air Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d30d1fd7978fa927a2508001cd99a7183f99a9b4abcf611f03c8dddcf7c35f47',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0556-silicon-tetrahydride','Silicon tetrahydride','September 2007, third printing','Publication 2005-149, PDF page 309',NULL,'7803-62-5','Silicon tetrahydride',NULL,'None available','Monosilane, Silane, Silicane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 309.
Formula: SiH4
RTECS: VV1400000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 ppm (7 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless gas with a repulsive odor.
Incompatibilities and reactivities: Halogens (bromine, chlorine, carbonyl chloride, antimony pentachloride, tin(IV) chloride), water
Exposure routes, symptoms, and target organs: ER: Inh SY: Irrit eyes, skin, muc memb; nau, head TO: Eyes, skin, resp sys, CNS
First aid: Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d7271dab1a3054d5449cd6126aef6b526cac9df5551ac0c3e3badcb69bb3b045',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0557-silver-metal-dust-and-soluble-compounds-as-ag','Silver (metal dust and soluble compounds, as Ag)','September 2007, third printing','Publication 2005-149, PDF page 310',NULL,'7440-22-4','Silver (metal dust and soluble compounds, as Ag)',NULL,'NIOSH 7300, 7301, 9102 OSHA ID121','Silver metal: Argentum Synonyms of soluble silver compounds such as Silver nitrate (AgNO3) vary depending upon the specific compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 310.
Formula: Ag (metal)
RTECS: VW3500000
IDLH: 10 mg/m 3 (as Ag)
Exposure limits: NIOSH REL: TWA 0.01 mg/m3 OSHA PEL: TWA 0.01 mg/m3
Measurement methods: NIOSH 7300, 7301, 9102 OSHA ID121
Physical description: Metal: White, lustrous solid.
Incompatibilities and reactivities: Acetylene, ammonia, hydrogen peroxide, bromoazide, chlorine trifluoride, ethyleneimine, oxalic acid, tartaric acid
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Blue-gray eyes, nasal septum, throat, skin; irrit, ulceration skin; GI dist TO: Nasal septum, skin, eyes
First aid: Eye: Irr immed Skin: Water flush Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','091ca92fd8fdc76beefcb3d18e680c6f1fe0d063b1b2d9f44a50b161f569e963',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0558-soapstone-containing-less-than-1-quartz','Soapstone (containing less than 1% quartz)','September 2007, third printing','Publication 2005-149, PDF page 310',NULL,NULL,'Soapstone (containing less than 1% quartz)',NULL,'NIOSH 0500','Massive talc, Soapstone silicate, Steatite','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 310.
Formula: 3MgO-4SiO2-H2O
RTECS: VV8780000
IDLH: 3000 mg/m3
Exposure limits: NIOSH REL: TWA 6 mg/m3 (total) TWA 3 mg/m3 (resp) OSHA PEL†: TWA 20 mppcf
Measurement methods: NIOSH 0500
Physical description: Odorless, white-gray powder.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Pneumoconiosis: cough, dysp; digital clubbing; cyan; basal crackles, cor pulmonale TO: Resp sys, CVS
First aid: Eye: Irr immed Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','91482e9500f3d88fd0431853eddd20e91deb0298153ccc61a6a2123b0f453ecf',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0559-sodium-aluminum-fluoride-as-f','Sodium aluminum fluoride (as F)','September 2007, third printing','Publication 2005-149, PDF page 311',NULL,'15096-52-3','Sodium aluminum fluoride (as F)',NULL,'NIOSH 7902 OSHA ID110','Cryocide, Cryodust, Cryolite, Sodium hexafluoroaluminate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 311.
Formula: Na3AlF6
RTECS: WA9625000
IDLH: 250 mg/m3 (as F)
Exposure limits: NIOSH REL*: TWA 2.5 mg/m3 OSHA PEL*: TWA 2.5 mg/m3 [*Note: The REL and PEL also apply to other inorganic, solid fluorides (as F).]
Measurement methods: NIOSH 7902 OSHA ID110
Physical description: Colorless to dark odorless solid. [pesticide] [Note: Loses color on heating.]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, resp sys; nau, abdom pain, diarr; salv, thirst, sweat; stiff spine; derm; calcification of ligaments of ribs, pelvis TO: Eyes, skin, resp sys, CNS, skeleton, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Fresh air Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','41fe6b350c2dc07f620cf209a321b762f0bfd2728c2398a027014e448eb15ec9',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0560-sodium-azide','Sodium azide','September 2007, third printing','Publication 2005-149, PDF page 311',NULL,'26628-22-8','Sodium azide',NULL,'OSHA ID121, ID211','Azide, Azium, Sodium salt of hydrazoic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 311.
Formula: NaN3
RTECS: VY8050000
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.1 ppm (as HN3) [skin] C 0.3 mg/m3 (as NaN3) [skin] OSHA PEL†: none
Measurement methods: OSHA ID121, ID211
Physical description: Colorless to white, odorless, crystalline solid. [pesticide] [Note: Forms hydrazoic acid (HN3) in water.]
Incompatibilities and reactivities: Acids, metals, water [Note: Over a period of time, sodium azide may react with copper, lead, brass, or solder in plumbing systems to form an accumulation of the HIGHLY EXPLOSIVE compounds of lead azide & copper azide.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; head, dizz, lass, blurred vision; low BP, bradycardia; kidney changes TO: Eyes, skin, CNS, CVS, kidneys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','1ed0c9712281b22696765aa7a617f9cf208cc6a1f45611129ed59255dcdcc715',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0561-sodium-bisulfite','Sodium bisulfite','September 2007, third printing','Publication 2005-149, PDF page 312',NULL,'7631-90-5','Sodium bisulfite',NULL,'NIOSH 0500','Monosodium salt of sulfurous acid, Sodium acid bisulfite, Sodium bisulphite, Sodium hydrogen sulfite','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 312.
Formula: NaHSO3
RTECS: VZ2000000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 0500
Physical description: White crystals or powder with a slight odor of sulfur dioxide.
Incompatibilities and reactivities: Heat (decomposes) [Note: Slowly oxidized to the sulfate on exposure to air.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Breath: Fresh air Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ffbce74a68f678e465f16a82bc4d2349b44b5f623ab8dedcee8afbc6c18051f3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0562-sodium-cyanide-as-cn','Sodium cyanide (as CN)','September 2007, third printing','Publication 2005-149, PDF page 312',NULL,'143-33-9','Sodium cyanide (as CN)',NULL,'NIOSH 6010, 7904','Sodium salt of hydrocyanic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 312.
Formula: NaCN
RTECS: VZ7525000
IDLH: 25 mg/m3 (as CN)
Exposure limits: NIOSH REL*: C 5 mg/m3 (4.7 ppm) [10-minute] OSHA PEL*: TWA 5 mg/m3 [*Note: The REL and PEL also apply to other cyanides (as CN) except Hydrogen cyanide.]
Measurement methods: NIOSH 6010, 7904
Physical description: White, granular or crystalline solid with a faint, almond-like odor.
Incompatibilities and reactivities: Strong oxidizers (such as acids, acid salts, chlorates & nitrates) [Note: Absorbs moisture from the air forming a syrup.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; asphy; lass, head, conf; nau, vomit; incr resp rate; slow gasping respiration; thyroid, blood changes TO: Eyes, skin, CVS, CNS, thyroid, blood
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f198f25023a5fab6adc5eb262e1610936de30a31e9d8303965d60554e40f9057',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0563-sodium-fluoride-as-f','Sodium fluoride (as F)','September 2007, third printing','Publication 2005-149, PDF page 313',NULL,'7681-49-4','Sodium fluoride (as F)',NULL,'NIOSH 7902, 7906 OSHA ID110','Floridine, Sodium monofluoride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 313.
Formula: NaF
RTECS: WB0350000
IDLH: 250 mg/m3 (as F)
Exposure limits: NIOSH REL*: TWA 2.5 mg/m3 OSHA PEL*: TWA 2.5 mg/m3 [*Note: The REL and PEL also apply to other inorganic, solid fluorides (as F).]
Measurement methods: NIOSH 7902, 7906 OSHA ID110
Physical description: Odorless, white powder or colorless crystals. [Note: Pesticide grade is often dyed blue.]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, resp sys; nau, abdom pain, diarr; salv, thirst, sweat; stiff spine; derm; calcification of ligaments of ribs, pelvis TO: Eyes, skin, resp sys, CNS, skeleton, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Fresh air Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6653ea958f85caf0462a39ce81c204a829ab5e4375c4ef7e4d27da4e11747ed2',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0564-sodium-fluoroacetate','Sodium fluoroacetate','September 2007, third printing','Publication 2005-149, PDF page 313',NULL,'62-74-8','Sodium fluoroacetate',NULL,'NIOSH S301 (II-5)','SFA, Sodium monofluoroacetate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 313.
Formula: FCH2COONa
RTECS: AH9100000
IDLH: 2.5 mg/m3
Exposure limits: NIOSH REL: TWA 0.05 mg/m3 ST 0.15 mg/m3 [skin] OSHA PEL†: TWA 0.05 mg/m3 [skin]
Measurement methods: NIOSH S301 (II-5)
Physical description: Fluffy, colorless to white (sometimes dyed black), odorless powder. [Note: A liquid above 95°F.] [rodenticide]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Vomit; anxi, auditory halu; facial pares; twitch face musc; pulsus altenans, ectopic heartbeat, tacar, card arrhy; pulm edema; nystagmus; convuls; liver, kidney damage TO: Resp sys, CVS, liver, kidneys, CNS
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a363d481769cc6dee237491a0981ceb6de8fa40f40049a6c0a264452f3c9221d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0565-sodium-hydroxide','Sodium hydroxide','September 2007, third printing','Publication 2005-149, PDF page 314',NULL,'1310-73-2','Sodium hydroxide',NULL,'NIOSH 7401','Caustic soda, Lye, Soda lye, Sodium hydrate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 314.
Formula: NaOH
RTECS: WB4900000
IDLH: 10 mg/m3
Exposure limits: NIOSH REL: C 2 mg/m3 OSHA PEL†: TWA 2 mg/m3
Measurement methods: NIOSH 7401
Physical description: Colorless to white, odorless solid (flakes, beads, granular form).
Incompatibilities and reactivities: Water; acids; flammable liquids; organic halogens; metals such as aluminum, tin & zinc; nitromethane [Note: Corrosive to metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; pneu; eye, skin burns; temporary loss of hair TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ad1598c76fe2852d79873f71c9f38f6b606aa298c0715d66d041bab617a079b1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0566-sodium-metabisulfite','Sodium metabisulfite','September 2007, third printing','Publication 2005-149, PDF page 314',NULL,'7681-57-4','Sodium metabisulfite',NULL,'NIOSH 0500','Disodium pyrosulfite, Sodium metabisulphite, Sodium pyrosulfite','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 314.
Formula: Na2S2O5
RTECS: UX8225000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 0500
Physical description: White to yellowish crystals or powder with an odor of sulfur dioxide.
Incompatibilities and reactivities: Heat (decomposes) [Note: Slowly oxidized to the sulfate on exposure to air & moisture.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Breath: Fresh air Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','27b4f85410e46ab6729950b215da00d8cba5a8e261bd97c3449ed7668eefd9d6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0567-starch','Starch','September 2007, third printing','Publication 2005-149, PDF page 315',NULL,'9005-25-8','Starch',NULL,'NIOSH 0500, 0600','Corn starch, Rice starch, Sorghum gum, α-Starch, Starch gum, Tapioca starch','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 315.
Formula: (C6H10O5)n
RTECS: GM5090000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: Fine, white, odorless powder. [Note: A carbohydrate polymer composed of 25% amylose & 75% amylpectin.]
Incompatibilities and reactivities: Oxidizers, acids, iodine, alkalis
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; cough, chest pain; derm; rhin TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Fresh air Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','dbd580715cefde501b84e381366a5173f87a8b0435368e87221130394e2eda57',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0568-stibine','Stibine','September 2007, third printing','Publication 2005-149, PDF page 315',NULL,'7803-52-3','Stibine',NULL,'NIOSH 6008','Antimony hydride, Antimony trihydride, Hydrogen antimonide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 315.
Formula: SbH3
RTECS: WJ0700000
IDLH: 5 ppm
Exposure limits: NIOSH REL: TWA 0.1 ppm (0.5 mg/m3) OSHA PEL: TWA 0.1 ppm (0.5 mg/m3)
Measurement methods: NIOSH 6008
Physical description: Colorless gas with a disagreeable odor like hydrogen sulfide.
Incompatibilities and reactivities: Acids, halogenated hydrocarbons, oxidizers, moisture, chlorine, ozone, ammonia
Exposure routes, symptoms, and target organs: ER: Inh SY: Head, lass; nau, abdom pain; lumbar pain, hema, hemolytic anemia; jaun; pulm irrit TO: Blood, liver, kidneys, resp sys
First aid: Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7e38b67ca8f7e71d7e89477ba3911ddc3a1333d346e8b8058ac159784f55f5b4',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0569-stoddard-solvent','Stoddard solvent','September 2007, third printing','Publication 2005-149, PDF page 316',NULL,'8052-41-3','Stoddard solvent',NULL,'NIOSH 1550','Dry cleaning safety solvent, Mineral spirits, Petroleum solvent, Spotting naphtha [Note: A refined petroleum solvent with a flash point of 102-110°F, boiling point of 309-396°F, and containing >65% C10 or higher hydrocarbons.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 316.
RTECS: WJ8925000
IDLH: 20,000 mg/m3
Exposure limits: NIOSH REL: TWA 350 mg/m3 C 1800 mg/m3 [15-minute] OSHA PEL†: TWA 500 ppm (2900 mg/m3)
Measurement methods: NIOSH 1550
Physical description: Colorless liquid with a kerosene-like odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, nose, throat; dizz; derm; chemical pneu (aspir liquid); in animals: kidney damage TO: Eyes, skin, resp sys, CNS, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','11acce02226c15c604687909d27e85abd256f752d87993de100ae0164847c360',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0570-strychnine','Strychnine','September 2007, third printing','Publication 2005-149, PDF page 316',NULL,'57-24-9','Strychnine',NULL,'NIOSH 5016','Nux vomica, Strynchnos','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 316.
Formula: C21H22N2O2
RTECS: WL2275000
IDLH: 3 mg/m3
Exposure limits: NIOSH REL: TWA 0.15 mg/m3 OSHA PEL: TWA 0.15 mg/m3
Measurement methods: NIOSH 5016
Physical description: Colorless to white, odorless, crystalline solid. [pesticide]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Stiff neck, facial musc; restless, anxi, incr acuity of perception; incr reflex excitability; cyan; tetanic convuls with opisthotonos TO: CNS
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','1ac05795038814d27aca472def6fe0aff71e6c198e0853cf6c95ebbd5d9c06fa',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0571-styrene','Styrene','September 2007, third printing','Publication 2005-149, PDF page 317',NULL,'100-42-5','Styrene',NULL,'NIOSH 1501, 3800 OSHA 9, 89','Ethenyl benzene, Phenylethylene, Styrene monomer, Styrol, Vinyl benzene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 317.
Formula: C6H5CH=CH2
RTECS: WL3675000
IDLH: 700 ppm
Exposure limits: NIOSH REL: TWA 50 ppm (215 mg/m3) ST 100 ppm (425 mg/m3) OSHA PEL†: TWA 100 ppm C 200 ppm 600 ppm (5-minute maximum peak in any 3 hours)
Measurement methods: NIOSH 1501, 3800 OSHA 9, 89
Physical description: Colorless to yellow, oily liquid with a sweet, floral odor.
Incompatibilities and reactivities: Oxidizers, catalysts for vinyl polymers, peroxides, strong acids, aluminum chloride [Note: May polymerize if contaminated or subjected to heat. Usually contains an inhibitor such as tert-butylcatechol.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose, resp sys; head, lass, dizz, conf, mal, drow, unsteady gait; narco; defatting derm; possible liver inj; repro effects TO: Eyes, skin, resp sys, CNS, liver, repro sys
First aid: Eye: Irr immed Skin: Water flush Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a05f8b35dc9e8693fcd8838ecf4ba3b44062f8b124b93fc20787e50f1c38b020',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0572-subtilisins','Subtilisins','September 2007, third printing','Publication 2005-149, PDF page 317',NULL,'1395-21-7; 9014-01-1','Subtilisins',NULL,'None available','Bacillus subtilis, Bacillus subtilis BPN, Bacillus subtilis Carlsburg, Proteolytic enzymes, Subtilisin BPN, Subtilisin Carlsburg [Note: Commercial proteolytic enzymes are used in laundry detergents.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 317.
RTECS: CO9450000; CO9550000
IDLH: N.D.
Exposure limits: NIOSH REL: ST 0.00006 mg/m3 [60-minute] OSHA PEL†: none
Measurement methods: None available
Physical description: Light-colored, free-flowing powders. [Note: A protein containing numerous amino acids.]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; resp sens (enzyme asthma): sweat, head, chest pain, flu-like symptoms, cough, breathlessness, wheez TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c98a8438df3b57ea88cda093ecfe918af758684b743e15ffc55dfd0af5e838e9',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0573-succinonitrile','Succinonitrile','September 2007, third printing','Publication 2005-149, PDF page 318',NULL,'110-61-2','Succinonitrile',NULL,'NIOSH Nitriles Criteria Document','Butanedinitrile; 1,2-Dicyanoethane; Dinile; Ethylene cyanide; Ethylene dicyanide; Succinic dinitrile','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 318.
Formula: NCCH2CH2CN
RTECS: WN3850000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 6 ppm (20 mg/m3) OSHA PEL: none
Measurement methods: NIOSH Nitriles Criteria Document
Physical description: Colorless, odorless, waxy solid. [Note: Forms cyanide in the body.]
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; head, dizz, lass, conf, convuls; blurred vision; dysp; abdom pain, nau, vomit TO: Eyes, skin, resp sys, CNS, CVS
First aid: Eye: Irr immed Skin: Water wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','672c4989d410cab7dc6e36510fba1e3d2aab6b29acd979219817c2b81ac0b374',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0574-sucrose','Sucrose','September 2007, third printing','Publication 2005-149, PDF page 318',NULL,'57-50-1','Sucrose',NULL,'NIOSH 0500, 0600','Beet sugar, Cane sugar, Confectioner''s sugar, Granulated sugar, Rock candy, Saccarose, Sugar, Table sugar','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 318.
Formula: C12H22O11
RTECS: WN6500000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: Hard, white, odorless crystals, lumps, or powder. [Note: May have a characteristic, caramel odor when heated.]
Incompatibilities and reactivities: Oxidizers, sulfuric acid, nitric acid
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, upper resp sys; cough TO: Eyes, resp sys
First aid: Eye: Irr immed Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','65c3454e9196ed063bfc8a402a0e160dc93cfec04b20635167156600d76fc3ae',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0575-sulfur-dioxide','Sulfur dioxide','September 2007, third printing','Publication 2005-149, PDF page 319',NULL,'7446-09-5','Sulfur dioxide',NULL,'NIOSH 3800, 6004 OSHA ID104, ID200','Sulfurous acid anhydride, Sulfurous oxide, Sulfur oxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 319.
Formula: SO2
RTECS: WS4550000
IDLH: 100 ppm
Exposure limits: NIOSH REL: TWA 2 ppm (5 mg/m3) ST 5 ppm (13 mg/m3) OSHA PEL†: TWA 5 ppm (13 mg/m3)
Measurement methods: NIOSH 3800, 6004 OSHA ID104, ID200
Physical description: Colorless gas with a characteristic, irritating, pungent odor. [Note: A liquid below 14°F. Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Powdered alkali metals (such as sodium & potassium), water, ammonia, zinc, aluminum, brass, copper [Note: Reacts with water to form sulfurous acid (H2SO3).]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, nose, throat; rhin; choking, cough; reflex bronchoconstriction; liquid: frostbite TO: Eyes, skin, resp sys
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','32d32644cd95dc86207dd0fe52c351b2d2644e1a9cc68272a36809dd06f13631',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0576-sulfur-hexafluoride','Sulfur hexafluoride','September 2007, third printing','Publication 2005-149, PDF page 319',NULL,'2551-62-4','Sulfur hexafluoride',NULL,'NIOSH 6602','Sulfur fluoride [Note: May contain highly toxic sulfur pentafluoride as an impurity.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 319.
Formula: SF6
RTECS: WS4900000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1000 ppm (6000 mg/m3) OSHA PEL: TWA 1000 ppm (6000 mg/m3)
Measurement methods: NIOSH 6602
Physical description: Colorless, odorless gas. [Note: Shipped as a liquefied compressed gas. Condenses directly to a solid upon cooling.]
Incompatibilities and reactivities: Disilane
Exposure routes, symptoms, and target organs: ER: Inh SY: Asphy: incr breath rate, pulse rate; slight musc inco, emotional upset; lass, nau, vomit, convuls; liquid: frostbite TO: Resp sys
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d20917991c301123763a6819f6e860607459a4595c9f724d013e0b5f7d472980',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0577-sulfuric-acid','Sulfuric acid','September 2007, third printing','Publication 2005-149, PDF page 320',NULL,'7664-93-9','Sulfuric acid',NULL,'NIOSH 7903 OSHA ID113, ID165SG','Battery acid, Hydrogen sulfate, Oil of vitriol, Sulfuric acid (aqueous)','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 320.
Formula: H2SO4
RTECS: WS5600000
IDLH: 15 mg/m3
Exposure limits: NIOSH REL: TWA 1 mg/m3 OSHA PEL: TWA 1 mg/m3
Measurement methods: NIOSH 7903 OSHA ID113, ID165SG
Physical description: Colorless to dark-brown, oily, odorless liquid. [Note: Pure compound is a solid below 51°F. Often used in an aqueous solution.]
Incompatibilities and reactivities: Organic materials, chlorates, carbides, fulminates, water, powdered metals [Note: Reacts violently with water with evolution of heat. Corrosive to metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; pulm edema, bron; emphy; conj; stomatis; dental erosion; eye, skin burns; derm TO: Eyes, skin, resp sys, teeth
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2fea91f0af71441f1fc34a594c967da747bab670baed4a5b560a758e45774cba',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0578-sulfur-monochloride','Sulfur monochloride','September 2007, third printing','Publication 2005-149, PDF page 320',NULL,'10025-67-9','Sulfur monochloride',NULL,'None available','Sulfur chloride, Sulfur subchloride, Thiosulfurous dichloride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 320.
Formula: S2Cl2
RTECS: WS4300000
IDLH: 5 ppm
Exposure limits: NIOSH REL: C 1 ppm (6 mg/m3) OSHA PEL†: TWA 1 ppm (6 mg/m3)
Measurement methods: None available
Physical description: Light-amber to yellow-red, oily liquid with a pungent, nauseating, irritating odor.
Incompatibilities and reactivities: Peroxides, oxides of phosphorous, organics, water [Note: Decomposes violently in water to form hydrochloric acid, sulfur dioxide, sulfur, sulfite, thiosulfate, and hydrogen sulfide. Corrosive to metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; lac; cough; eye, skin burns; pulm edema TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9a7bf7869a6597d569dd0174dffebe1c6b56bb91a1398b4e2a93ac472c4635dc',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0579-sulfur-pentafluoride','Sulfur pentafluoride','September 2007, third printing','Publication 2005-149, PDF page 321',NULL,'5714-22-7','Sulfur pentafluoride',NULL,'None available','Disulfur decafluoride, Sulfur decafluoride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 321.
Formula: S2F10
RTECS: WS4480000
IDLH: 1 ppm
Exposure limits: NIOSH REL: C 0.01 ppm (0.1 mg/m3) OSHA PEL†: TWA 0.025 ppm (0.25 mg/m3)
Measurement methods: None available
Physical description: Colorless liquid or gas (above 84°F) with an odor like sulfur dioxide.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; in animals: pulm edema, hemorr TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f1706cf768ddd771bca8e4e2039fb97e10c52e78590fea51d8bb71c94b673adb',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0580-sulfur-tetrafluoride','Sulfur tetrafluoride','September 2007, third printing','Publication 2005-149, PDF page 321',NULL,'7783-60-0','Sulfur tetrafluoride',NULL,'OSHA ID110','Tetrafluorosulfurane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 321.
Formula: SF4
RTECS: WT4800000
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.1 ppm (0.4 mg/m3) OSHA PEL†: none
Measurement methods: OSHA ID110
Physical description: Colorless gas with an odor like sulfur dioxide. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Moisture, concentrated sulfuric acid, dioxygen difluoride [Note: Readily hydrolyzed by moisture, forming hydrofluoric acid & thionyl fluoride.]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, muc memb; eye, skin burns (from SF4 releasing hydrofluoric acid on exposure to moisture); liquid: frostbite; in animals: dysp, lass, rhin TO: Eyes, skin, resp sys
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b3015fdede16898972d6bd1f294fcfd2fe5478f9717a132974e4e95f1629157e',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0581-sulfuryl-fluoride','Sulfuryl fluoride','September 2007, third printing','Publication 2005-149, PDF page 322',NULL,'2699-79-8','Sulfuryl fluoride',NULL,'NIOSH 6012','Sulfur difluoride dioxide, Vikane®','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 322.
Formula: SO2F2
RTECS: WT5075000
IDLH: 200 ppm
Exposure limits: NIOSH REL: TWA 5 ppm (20 mg/m3) ST 10 ppm (40 mg/m3) OSHA PEL†: TWA 5 ppm (20 mg/m3)
Measurement methods: NIOSH 6012
Physical description: Colorless, odorless gas. [insecticide/fumigant] [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Conj, rhinitis, pharyngitis, pares; liquid: frostbite: in animals: narco, tremor, convuls; pulm edema; kidney inj TO: Eyes, skin, resp sys, CNS, kidneys
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','158545e5da7018e8bf3cc4cc519fae171288a0b1f8e035d873585c18052d7968',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0582-sulprofos','Sulprofos','September 2007, third printing','Publication 2005-149, PDF page 322',NULL,'35400-43-2','Sulprofos',NULL,'NIOSH 5600 OSHA PV2037','Bolstar®, O-Ethyl O-(4-methylthio)phenyl S-propylphosphorodithioate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 322.
Formula: C12H19O2PS3
RTECS: TE4165000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 5600 OSHA PV2037
Physical description: Tan-colored liquid with a sulfide-like odor.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing SY: Nau, vomit, abdom cramps, diarr, salv; head, dizz, lass; rhin, chest tight; blurred vision, miosis; card irreg; musc fasc; dysp TO: Resp sys, CNS, CVS, blood chol
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','314596fbbf9f445df7bc585c131ea850c83054568a9072463dadb4b33ca9aaa6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0583-2-4-5-t','2,4,5-T','September 2007, third printing','Publication 2005-149, PDF page 323',NULL,'93-76-5','2,4,5-T',NULL,'NIOSH 5001','2,4,5-Trichlorophenoxyacetic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 323.
Formula: Cl3C6H2OCH2COOH
RTECS: AJ8400000
IDLH: 250 mg/m3
Exposure limits: NIOSH REL: TWA 10 mg/m3 OSHA PEL: TWA 10 mg/m3
Measurement methods: NIOSH 5001
Physical description: Colorless to tan, odorless, crystalline solid. [herbicide]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: ataxia; skin irrit, acne-like rash; liver damage TO: Skin, liver, GI tract
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5fa3206d7052716ad4891f63977fb74f80fabf2cd630bbbc17b6af9aec48cc62',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0584-talc-containing-no-asbestos-and-less-than-1-quartz','Talc (containing no asbestos and less than 1% quartz)','September 2007, third printing','Publication 2005-149, PDF page 323',NULL,'14807-96-6','Talc (containing no asbestos and less than 1% quartz)',NULL,'NIOSH P&CAM355 (III)','Hydrous magnesium silicate, Steatite talc','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 323.
Formula: Mg3Si4O10(OH)2
RTECS: WW2710000
IDLH: 1000 mg/m3
Exposure limits: NIOSH REL: TWA 2 mg/m3 (resp) OSHA PEL†: TWA 20 mppcf
Measurement methods: NIOSH P&CAM355 (III)
Physical description: Odorless, white powder.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Fibrotic pneumoconiosis, irrit eyes TO: Eyes, resp sys, CVS
First aid: Eye: Irr immed Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9524170cdf3cad633c5a43076348cd0aeb506dff2a86f47559ef57e8894227c4',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0585-tantalum-metal-and-oxide-dust-as-ta','Tantalum (metal and oxide dust, as Ta)','September 2007, third printing','Publication 2005-149, PDF page 324',NULL,'7440-25-7','Tantalum (metal and oxide dust, as Ta)',NULL,'NIOSH 0500','Tantalum metal: Tantalum-181 Synonyms of other tantalum dusts (including oxide dusts) vary depending upon the specific compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 324.
Formula: Ta (metal)
RTECS: WW5505000
IDLH: 2500 mg/m3 (as Ta)
Exposure limits: NIOSH REL: TWA 5 mg/m3 ST 10 mg/m3 OSHA PEL: TWA 5 mg/m3
Measurement methods: NIOSH 0500
Physical description: Metal: Steel-blue to gray solid or black, odorless powder.
Incompatibilities and reactivities: Strong oxidizers, bromine trifluoride, fluorine
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin; in animals: pulm irrit TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5ddce26b4ca6f376e7992d237f32f71a782332e8add6766cc1da427ff381b0c6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0586-tedp','TEDP','September 2007, third printing','Publication 2005-149, PDF page 324',NULL,'3689-24-5','TEDP',NULL,'None available','Bladafum®, Dithion®, Sulfotep, Tetraethyl dithionopyrophosphate, Tetraethyl dithiopyrophosphate, Thiotepp®','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 324.
Formula: [(CH3CH2O)2PS]2O
RTECS: XN4375000
IDLH: 10 mg/m3
Exposure limits: NIOSH REL: TWA 0.2 mg/m3 [skin] OSHA PEL: TWA 0.2 mg/m3 [skin]
Measurement methods: None available
Physical description: Pale-yellow liquid with a garlic-like odor. [Note: A pesticide that may be absorbed on a solid carrier or mixed in a more flammable liquid.]
Incompatibilities and reactivities: Strong oxidizers, iron [Note: Corrosive to iron.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; eye pain, blurred vision, lac; rhin; head; cyan; anor, nau, vomit, diarr; local sweat, lass, twitch, para, Cheyne-Stokes respiration, convuls, low BP, card irreg TO: Eyes, skin, resp sys, CNS, CVS, blood chol
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3d70bd9acdb8b9db3c52a2a05890c233d8c4be65d83d70a82cd958336f8927e6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0587-tellurium','Tellurium','September 2007, third printing','Publication 2005-149, PDF page 325',NULL,'13494-80-9','Tellurium',NULL,'NIOSH 7300, 7301, 7303, 9102 OSHA ID121','Aurum paradoxum, Metallum problematum','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 325.
Formula: Te
RTECS: WY2625000
IDLH: 25 mg/m3 (as Te)
Exposure limits: NIOSH REL*: TWA 0.1 mg/m3 OSHA PEL*: TWA 0.1 mg/m3 [*Note: The REL and PEL also apply to other tellurium compounds (as Te) except Tellurium hexafluoride and Bismuth telluride.]
Measurement methods: NIOSH 7300, 7301, 7303, 9102 OSHA ID121
Physical description: Odorless, dark-gray to brown, amorphous powder or grayish-white, brittle solid.
Incompatibilities and reactivities: Oxidizers, chlorine, cadmium
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Garlic breath, sweat; dry mouth, metallic taste; drow; anor, nau, no sweat; derm; in animals: CNS, red blood cell changes TO: Skin, CNS, blood
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','d8cd3f4007346242aea588669e6fb4452bbe7247f44105bc49cdfb475d630c32',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0588-tellurium-hexafluoride','Tellurium hexafluoride','September 2007, third printing','Publication 2005-149, PDF page 325',NULL,'7783-80-4','Tellurium hexafluoride',NULL,'NIOSH S187 (II-3)','Tellurium fluoride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 325.
Formula: TeF6
RTECS: WY2800000
IDLH: 1 ppm
Exposure limits: NIOSH REL: TWA 0.02 ppm (0.2 mg/m3) OSHA PEL: TWA 0.02 ppm (0.2 mg/m3)
Measurement methods: NIOSH S187 (II-3)
Physical description: Colorless gas with a repulsive odor.
Incompatibilities and reactivities: Water [Note: Hydrolyzes slowly in water to telluric acid.]
Exposure routes, symptoms, and target organs: ER: Inh SY: Head; dysp; garlic breath; in animals: pulm edema TO: Resp sys
First aid: Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0e76151c6a3759c9f64d85f4a096f2005e02d153d0d3aaf8fb125e17f00ec05f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0589-temephos','Temephos','September 2007, third printing','Publication 2005-149, PDF page 326',NULL,'3383-96-8','Temephos',NULL,'NIOSH 0500, 0600 OSHA PV2056','Abate®; Temefos; O,O,O''O''-Tetramethyl O,O''-thiodi-p-phenylene phosphorothioate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 326.
Formula: S[C6H4OP(S)(OCH3)2]2
RTECS: TF6890000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600 OSHA PV2056
Physical description: White, crystalline solid or liquid (above 87°F). [insecticide] [Note: Technical grade is a viscous, brown liquid.]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, blurred vision; dizz; dysp; salv; abdom cramps, nau, diarr, vomit TO: Eyes, resp sys, CNS, CVS, blood chol
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','dd28a3155765ce15f3b13f98f854137d5524faf2a68dbf14b3cc70808ec4a3ca',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0590-tepp','TEPP','September 2007, third printing','Publication 2005-149, PDF page 326',NULL,'107-49-3','TEPP',NULL,'NIOSH 2504','Ethyl pyrophosphate, Tetraethyl pyrophosphate, Tetron®','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 326.
Formula: [(CH3CH2O)2PO]2O
RTECS: UX6825000
IDLH: 5 mg/m3
Exposure limits: NIOSH REL: TWA 0.05 mg/m3 [skin] OSHA PEL: TWA 0.05 mg/m3 [skin]
Measurement methods: NIOSH 2504
Physical description: Colorless to amber liquid with a faint, fruity odor. [insecticide] [Note: A solid below 32°F.]
Incompatibilities and reactivities: Strong oxidizers, alkalis, water [Note: Hydrolyzes quickly in water to form pyrophosphoric acid.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Eye pain, blurred vision, lac; rhin; head, chest tight, cyan; anor, nau, vomit, diarr; lass, twitch, para, Cheyne-Stokes respiration, convuls; low BP, card irreg; sweat TO: Eyes, resp sys, CNS, CVS, GI tract, blood chol
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','bf41dc85c5ffb92f8bf6e685b1b9937bbf32b95ee34312421cb4d989f7553105',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0591-m-terphenyl','m-Terphenyl','September 2007, third printing','Publication 2005-149, PDF page 327',NULL,'92-06-8','m-Terphenyl',NULL,'NIOSH 5021','m-Diphenylbenzene; 1,3-Diphenylbenzene; Isodiphenylbenzene; 3-Phenylbiphenyl; 1,3-Terphenyl; meta-Terphenyl; m-Triphenyl','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 327.
Formula: C6H5C6H4C6H5
RTECS: WZ6470000
IDLH: 500 mg/m3
Exposure limits: NIOSH REL: C 5 mg/m3 (0.5 ppm) OSHA PEL†: C 9 mg/m3 (1 ppm)
Measurement methods: NIOSH 5021
Physical description: Yellow solid (needles).
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; thermal skin burns; head; sore throat; in animals: liver, kidney damage TO: Eyes, skin, resp sys, liver, kidneys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','efae9312f3916a8a38af4e4c1ecde3146f0b1c14ae3e043dbe66505abf91ebb5',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0592-o-terphenyl','o-Terphenyl','September 2007, third printing','Publication 2005-149, PDF page 327',NULL,'84-15-1','o-Terphenyl',NULL,'NIOSH 5021','o-Diphenylbenzene; 1,2-Diphenylbenzene; 2-Phenylbiphenyl; 1,2-Terphenyl; ortho-Terphenyl; o-Triphenyl','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 327.
Formula: C6H5C6H4C6H5
RTECS: WZ6472000
IDLH: 500 mg/m3
Exposure limits: NIOSH REL: C 5 mg/m3 (0.5 ppm) OSHA PEL†: C 9 mg/m3 (1 ppm)
Measurement methods: NIOSH 5021
Physical description: Colorless or light-yellow solid.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; thermal skin burns; head; sore throat; in animals: liver, kidney damage TO: Eyes, skin, resp sys, liver, kidneys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b32fc2fd5923c3759ae167eae637b0bf6f4c9790e86e69f478f5708411fd6ae8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0593-p-terphenyl','p-Terphenyl','September 2007, third printing','Publication 2005-149, PDF page 328',NULL,'92-94-4','p-Terphenyl',NULL,'NIOSH 5021','p-Diphenylbenzene; 1,4-Diphenylbenzene; 4-Phenylbiphenyl; 1,4-Terphenyl; para-Terphenyl; p-Triphenyl','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 328.
Formula: C6H5C6H4C6H5
RTECS: WZ6475000
IDLH: 500 mg/m3
Exposure limits: NIOSH REL: C 5 mg/m3 (0.5 ppm) OSHA PEL†: C 9 mg/m3 (1 ppm)
Measurement methods: NIOSH 5021
Physical description: White or light-yellow solid.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; thermal skin burns; head; sore throat; in animals: liver, kidney damage TO: Eyes, skin, resp sys, liver, kidneys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5361a082b5660f8f53d21efa4f632a77242dcacd2472fbba61dc775604baec14',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0594-2-3-7-8-tetrachloro-dibenzo-p-dioxin','2,3,7,8-Tetrachloro-dibenzo-p-dioxin','September 2007, third printing','Publication 2005-149, PDF page 328',NULL,'1746-01-6','2,3,7,8-Tetrachloro-dibenzo-p-dioxin',NULL,'None available','Dioxin; Dioxine; TCDBD; TCDD; 2,3,7,8-TCDD [Note: Formed during past production of 2,4,5-trichlorophenol, 2,4,5-T & 2(2,4,5-trichlorophenoxy)propionic acid.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 328.
Formula: C12H4Cl4O2
RTECS: HP3500000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: none
Measurement methods: None available
Physical description: Colorless to white, crystalline solid. [Note: Exposure may occur through contact at previously contaminated worksites.]
Incompatibilities and reactivities: UV light (decomposes)
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes; allergic derm, chloracne; porphyria; GI dist; possible repro, terato effects; in animals: liver, kidney damage; hemorr; [carc] TO: Eyes, skin, liver, kidneys, repro sys [in animals: tumors at many sites]
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','754a5935da054fafd870ca4a5ba1359899b22d6348da31322475fd91a9ce4722',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0595-1-1-1-2-tetrachloro-2-2-difluoroethane','1,1,1,2-Tetrachloro-2,2-difluoroethane','September 2007, third printing','Publication 2005-149, PDF page 329',NULL,'76-11-9','1,1,1,2-Tetrachloro-2,2-difluoroethane',NULL,'NIOSH 1016 OSHA 7','2,2-Difluoro-1,1,1,2-tetrachloroethane; Freon® 112a; Halocarbon 112a; Refrigerant 112a','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 329.
Formula: CCl3CClF2
RTECS: KI1425000
IDLH: 2000 ppm
Exposure limits: NIOSH REL: TWA 500 ppm (4170 mg/m3) OSHA PEL: TWA 500 ppm (4170 mg/m3)
Measurement methods: NIOSH 1016 OSHA 7
Physical description: Colorless solid with a slight, ether-like odor. [Note: A liquid above 105°F.]
Incompatibilities and reactivities: Chemically-active metals such as potassium, beryllium, powdered aluminum, zinc, calcium, magnesium & sodium; acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin; CNS depres; pulm edema; drow; dysp TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a6e2da49ce2961afb68d6c613ca38676fbfe3305f4e7b8883dac28081c9d7c89',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0596-1-1-2-2-tetrachloro-1-2-difluoroethane','1,1,2,2-Tetrachloro-1,2-difluoroethane','September 2007, third printing','Publication 2005-149, PDF page 329',NULL,'76-12-0','1,1,2,2-Tetrachloro-1,2-difluoroethane',NULL,'NIOSH 1016 OSHA 7','1,2-Difluoro-1,1,2,2-tetrachloroethane; Freon® 112; Halocarbon 112; Refrigerant 112','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 329.
Formula: CCl2FCCl2F
RTECS: KI1420000
IDLH: 2000 ppm
Exposure limits: NIOSH REL: TWA 500 ppm (4170 mg/m3) OSHA PEL: TWA 500 ppm (4170 mg/m3)
Measurement methods: NIOSH 1016 OSHA 7
Physical description: Colorless solid or liquid (above 77°F) with a slight, ether-like odor.
Incompatibilities and reactivities: Chemically-active metals such as potassium, beryllium, powdered aluminum, zinc, magnesium, calcium & sodium; acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: irrit eyes, skin; conj; pulm edema; narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','265b491cc1a0a52b496cffbff4119956840fe2d1a877866d69edb68c3ce2731a',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0597-1-1-1-2-tetrachloroethane','1,1,1,2-Tetrachloroethane','September 2007, third printing','Publication 2005-149, PDF page 330',NULL,'630-20-6','1,1,1,2-Tetrachloroethane',NULL,'None available','None','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 330.
Formula: CCl3CH2Cl
RTECS: KI8450000
IDLH: N.D.
Exposure limits: NIOSH REL: Handle with caution in the workplace. See Appendix C (Chloroethanes) OSHA PEL: none
Measurement methods: None available
Physical description: Yellowish-red liquid.
Incompatibilities and reactivities: Potassium; sodium; dinitrogen tetraoxide; potassium hydroxide; nitrogen tetroxide; sodium potassium alloy; 2,4-dinitrophenyl disulfide
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin; lass, restless, irreg respiration, musc inco; in animals: liver changes TO: Eyes, skin, CNS, liver
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','daec15e6a9e8641f161c34927d1edd652211990d6d64b31d0a54d63c59ee48ec',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0598-1-1-2-2-tetrachloroethane','1,1,2,2-Tetrachloroethane','September 2007, third printing','Publication 2005-149, PDF page 330',NULL,'79-34-5','1,1,2,2-Tetrachloroethane',NULL,'NIOSH 1019, 2562 OSHA 7','Acetylene tetrachloride, Symmetrical tetrachloroethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 330.
Formula: CHCl2CHCl2
RTECS: KI8575000
IDLH: Ca [100 ppm]
Exposure limits: NIOSH REL: Ca TWA 1 ppm (7 mg/m3) [skin] See Appendix A See Appendix C (Chloroethanes) OSHA PEL†: TWA 5 ppm (35 mg/m3) [skin]
Measurement methods: NIOSH 1019, 2562 OSHA 7
Physical description: Colorless to pale-yellow liquid with a pungent, chloroform-like odor.
Incompatibilities and reactivities: Chemically-active metals, strong caustics, fuming sulfuric acid [Note: Degrades slowly when exposed to air.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Nau, vomit, abdom pain; tremor fingers; jaun, hepatitis, liver tend; derm; leucyt; kidney damage; [carc] TO: Skin, liver, kidneys, CNS, GI tract [in animals: liver tumors]
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8160a4bdb5967a59e999d6af004a680445657d77326261492f9dd1a3eb0b99c0',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0599-tetrachloroethylene','Tetrachloroethylene','September 2007, third printing','Publication 2005-149, PDF page 331',NULL,'127-18-4','Tetrachloroethylene',NULL,NULL,'Perchlorethylene, Perchloroethylene, Perk, Tetrachlorethylene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 331.
Formula: Cl2C=CCl2
RTECS: KX3850000
IDLH: Ca [150 ppm]
Exposure limits: NIOSH REL: Ca Minimize workplace exposure concentrations. See Appendix A OSHA PEL†: TWA 100 ppm C 200 ppm (for 5 mins. in any 3-hr. period), with a maximum peak of 300 ppm
Physical description: Colorless liquid with a mild, chloroform-like odor. Measurement Methods (see Table 1): NIOSH 1003 OSHA 1001
Incompatibilities and reactivities: Strong oxidizers; chemically-active metals such as lithium, beryllium & barium; caustic soda; sodium hydroxide; potash
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat, resp sys; nau; flush face, neck; dizz, inco; head, drow; skin eryt; liver damage; [carc] TO: Eyes, skin, resp sys, liver, kidneys, CNS [in animals: liver tumors]
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b3439db4df3430b99254bc380eefaf87e11801b02de86409465d55362e32728c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0600-tetrachloronaphthalene','Tetrachloronaphthalene','September 2007, third printing','Publication 2005-149, PDF page 331',NULL,'1335-88-2','Tetrachloronaphthalene',NULL,'NIOSH S130 (II-2)','Halowax®, Nibren wax, Seekay wax','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 331.
Formula: C10H4Cl4
RTECS: QK3700000
IDLH: See Appendix F
Exposure limits: NIOSH REL: TWA 2 mg/m3 [skin] OSHA PEL: TWA 2 mg/m3 [skin]
Measurement methods: NIOSH S130 (II-2)
Physical description: Colorless to pale-yellow solid with an aromatic odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Acne-form derm; head, lass, anor, dizz; jaun, liver inj TO: Liver, skin, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c3be73d64676902d9ec22e7f880d6995afcba96615166d09cd00e526747c3c24',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0601-tetraethyl-lead-as-pb','Tetraethyl lead (as Pb)','September 2007, third printing','Publication 2005-149, PDF page 332',NULL,'78-00-2','Tetraethyl lead (as Pb)',NULL,'NIOSH 2533','Lead tetraethyl, TEL, Tetraethylplumbane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 332.
Formula: Pb(C2H5)4
RTECS: TP4550000
IDLH: 40 mg/m3 (as Pb)
Exposure limits: NIOSH REL: TWA 0.075 mg/m3 [skin] OSHA PEL: TWA 0.075 mg/m3 [skin]
Measurement methods: NIOSH 2533
Physical description: Colorless liquid (unless dyed red, orange, or blue) with a pleasant, sweet odor. [Note: Main usage is in anti-knock additives for gasoline.]
Incompatibilities and reactivities: Strong oxidizers, sulfuryl chloride, rust, potassium permanganate [Note: Decomposes slowly at room temperature and more rapidly at higher temperatures.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Insom, lass, anxiety; tremor, hyper-reflexia, spasticity; bradycardia, hypotension, hypothermia, pallor, nau, anor, low- wgt; conf, halu, psychosis, mania, convuls, coma; eye irrit TO: CNS, CVS, kidneys, eyes
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2ab826f72dd97f328fdf1f22e42902e64f9fb726d8a81c94a37db234015f2ae8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0602-tetrahydrofuran','Tetrahydrofuran','September 2007, third printing','Publication 2005-149, PDF page 332',NULL,'109-99-9','Tetrahydrofuran',NULL,'NIOSH 1609, 3800 OSHA 7','Diethylene oxide; 1,4-Epoxybutane; Tetramethylene oxide; THF','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 332.
Formula: C4H8O
RTECS: LU5950000
IDLH: 2000 ppm [10%LEL]
Exposure limits: NIOSH REL: TWA 200 ppm (590 mg/m3) ST 250 ppm (735 mg/m3) OSHA PEL†: TWA 200 ppm (590 mg/m3)
Measurement methods: NIOSH 1609, 3800 OSHA 7
Physical description: Colorless liquid with an ether-like odor.
Incompatibilities and reactivities: Strong oxidizers, lithium-aluminum alloys [Note: Peroxides may accumulate upon prolonged storage in presence of air.]
Exposure routes, symptoms, and target organs: ER: Inh, Con, Ing SY: Irrit eyes, upper resp sys; nau, dizz, head, CNS depres TO: Eyes, resp sys, CNS
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','36cd5b411b196f76b589fa0832fede1a421668b0adabfa384e04305e0139387f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0603-tetramethyl-lead-as-pb','Tetramethyl lead (as Pb)','September 2007, third printing','Publication 2005-149, PDF page 333',NULL,'75-74-1','Tetramethyl lead (as Pb)',NULL,'NIOSH 2534','Lead tetramethyl, Tetramethylplumbane, TML','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 333.
Formula: Pb(CH3)4
RTECS: TP4725000
IDLH: 40 mg/m3 (as Pb)
Exposure limits: NIOSH REL: TWA 0.075 mg/m3 [skin] OSHA PEL: TWA 0.075 mg/m3 [skin]
Measurement methods: NIOSH 2534
Physical description: Colorless liquid (unless dyed red, orange, or blue) with a fruity odor. [Note: Main usage is in anti-knock additives for gasoline.]
Incompatibilities and reactivities: Strong oxidizers such as sulfuryl chloride or potassium permanganate
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Insom, bad dreams, restless, anxious; hypotension; nau, anor; delirium, mania, convuls; coma TO: CNS, CVS, kidneys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','1ea52b9acaeac81704b399e17a47a6f922cbcb5ca0515e5dac4eacddbcf4db3b',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0604-tetramethyl-succinonitrile','Tetramethyl succinonitrile','September 2007, third printing','Publication 2005-149, PDF page 333',NULL,'3333-52-6','Tetramethyl succinonitrile',NULL,'NIOSH S155 (II-3) OSHA 7','Tetramethyl succinodinitrile, TMSN','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 333.
Formula: (CH3)2C(CN)C(CN)(CH3)2
RTECS: WN4025000
IDLH: 5 ppm
Exposure limits: NIOSH REL: TWA 3 mg/m3 (0.5 ppm) [skin] OSHA PEL: TWA 3 mg/m3 (0.5 ppm) [skin]
Measurement methods: NIOSH S155 (II-3) OSHA 7
Physical description: Colorless, odorless solid. [Note: Forms cyanide in the body.]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Head, nau; convuls, coma; liver, kidney, GI effects TO: CNS, liver, kidneys, GI tract
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e88c36564f89ed6a9b2415255a9920aa2611a0204f2ac6459659c473c2557f85',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0605-tetranitromethane','Tetranitromethane','September 2007, third printing','Publication 2005-149, PDF page 334',NULL,'509-14-8','Tetranitromethane',NULL,'NIOSH 3513','Tetan, TNM','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 334.
Formula: C(NO2)4
RTECS: PB4025000
IDLH: 4 ppm
Exposure limits: NIOSH REL: TWA 1 ppm (8 mg/m3) OSHA PEL: TWA 1 ppm (8 mg/m3)
Measurement methods: NIOSH 3513
Physical description: Colorless to pale-yellow liquid or solid (below 57°F) with a pungent odor.
Incompatibilities and reactivities: Hydrocarbons, alkalis, metals, oxidizers, aluminum, toluene, cotton [Note: Combustible material wet with tetranitromethane may be highly explosive.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; dizz, head; chest pain, dysp; methemo, cyan; skin burns TO: Eyes, skin, resp sys, blood, CNS
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f53670ae3fe9aa427c068238ea3f4b4ceae1539a3051825ce5e229e96eddd72b',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0606-tetrasodium-pyrophosphate','Tetrasodium pyrophosphate','September 2007, third printing','Publication 2005-149, PDF page 334',NULL,'7722-88-5','Tetrasodium pyrophosphate',NULL,'NIOSH 0500','Pyrophosphate, Sodium pyrophosphate, Tetrasodium diphosphate, Tetrasodium pyrophosphate (anhydrous), TSPP','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 334.
Formula: Na4P2O7
RTECS: UX7350000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 0500
Physical description: Odorless, white powder or granules. [Note: The decahydrate (Na4P2O7×10H2O) is in the form of colorless, transparent crystals.]
Incompatibilities and reactivities: Strong acids
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; derm TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e59d734a36c4cc97dbb704d9da5b4c0b13617b8a07043adc3ad203d046deba17',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0607-tetryl','Tetryl','September 2007, third printing','Publication 2005-149, PDF page 335',NULL,'479-45-8','Tetryl',NULL,'NIOSH S225 (II-3)','N-Methyl-N,2,4,6-tetranitroaniline; Nitramine; 2,4,6-Tetryl; 2,4,6-Trinitrophenyl-N-methylnitramine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 335.
Formula: (NO2)3C6H2N(NO2)CH3
RTECS: BY6300000
IDLH: 750 mg/m3
Exposure limits: NIOSH REL: TWA 1.5 mg/m3 [skin] OSHA PEL: TWA 1.5 mg/m3 [skin]
Measurement methods: NIOSH S225 (II-3)
Physical description: Colorless to yellow, odorless, crystalline solid.
Incompatibilities and reactivities: Oxidizable materials, hydrazine
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Sens derm, itch, eryt; edema on nasal folds, cheeks, neck; kera; sneez; anemia; cough, coryza; irrity; mal, head, lass, insom; nau, vomit; liver, kidney damage TO: Eyes, skin, resp sys, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','56a3d361eeaf2dc93a2c94ac77ec30f49daccbf7356d8db1ea11ca1c1ea97bfc',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0608-thallium-soluble-compounds-as-tl','Thallium (soluble compounds, as Tl)','September 2007, third printing','Publication 2005-149, PDF page 335',NULL,NULL,'Thallium (soluble compounds, as Tl)',NULL,'NIOSH 7300, 7301, 7303, 9102 OSHA ID121','Synonyms vary depending upon the specific soluble thallium compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 335.
IDLH: 15 mg/m3 (as Tl)
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 [skin] OSHA PEL: TWA 0.1 mg/m3 [skin]
Measurement methods: NIOSH 7300, 7301, 7303, 9102 OSHA ID121
Physical description: Appearance and odor vary depending upon the specific soluble thallium compound.
Incompatibilities and reactivities: Varies
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Nau, diarr, abdom pain, vomit; ptosis, strabismus; peri neuritis, tremor; retster tight, chest pain, pulm edema; convuls, chorea, psychosis; liver, kidney damage; alopecia; pares legs TO: Eyes, resp sys, CNS, liver, kidneys, GI tract, body hair
First aid: Eye: Irr immed Skin: Water flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b54abf4186570573e6974fba8684302388d2bfdcf4d38c5f9612449bc66deae9',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0609-4-4-thiobis-6-tert-butyl-m-cresol','4,4''-Thiobis(6-tert-butyl-m-cresol)','September 2007, third printing','Publication 2005-149, PDF page 336',NULL,'96-69-5','4,4''-Thiobis(6-tert-butyl-m-cresol)',NULL,'NIOSH 0500, 0600','4,4''-Thiobis(3-methyl-6-tert-butylphenol); 1,1''-Thiobis(2-methyl-4-hydroxy-5-tert-butylbenzene)','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 336.
Formula: [CH3(OH)C6H2C(CH3)3]2S
RTECS: GP3150000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: Light-gray to tan powder with a slightly aromatic odor.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Breath: Fresh air Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2e4554d88db29b19479dfd829954ca741f002b3ad13cacaff617ad730a2c9ccd',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0610-thioglycolic-acid','Thioglycolic acid','September 2007, third printing','Publication 2005-149, PDF page 336',NULL,'68-11-1','Thioglycolic acid',NULL,'None available','Acetyl mercaptan, Mercaptoacetate, Mercaptoacetic acid, 2-Mercaptoacetic acid, 2-Thioglycolic acid, Thiovanic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 336.
Formula: HSCH2COOH
RTECS: AI5950000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1 ppm (4 mg/m3) [skin] OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless liquid with a strong, disagreeable odor characteristic of mercaptans. [Note: Olfactory fatigue may occur after short exposures.]
Incompatibilities and reactivities: Air, strong oxidizers, bases, active metals (e.g., sodium potassium, magnesium, calcium) [Note: Readily oxidized by air.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; lac, corn damage; skin burns, blisters; in animals: lass; gasping respirations; convuls TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','312d2feb99ec6b48a8538b3a05944133298dd19f43cc4ed74bf8450d2f083cdc',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0611-thionyl-chloride','Thionyl chloride','September 2007, third printing','Publication 2005-149, PDF page 337',NULL,'7719-09-7','Thionyl chloride',NULL,'None available','Sulfinyl chloride, Sulfur chloride oxide, Sulfurous dichloride, Sulfurous oxychloride, Thionyl dichloride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 337.
Formula: SOCl2
RTECS: XM5150000
IDLH: N.D.
Exposure limits: NIOSH REL: C 1 ppm (5 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless to yellow to reddish liquid with a pungent odor like sulfur dioxide. [Note: Fumes form when exposed to moist air.]
Incompatibilities and reactivities: Water, acids, alkalis, ammonia, chloryl perchlorate [Note: Reacts violently with water to form sulfur dioxide & hydrogen chloride.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; eye, skin burns TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0a3cd45b519e54604642697106e1edf01c8f4debad1aa8df31b5018d27fb8bf6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0612-thiram','Thiram','September 2007, third printing','Publication 2005-149, PDF page 337',NULL,'137-26-8','Thiram',NULL,'NIOSH 5005','bis(Dimethylthiocarbamoyl) disulfide, Tetramethylthiuram disulfide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 337.
Formula: C6H12N2S4
RTECS: JO1400000
IDLH: 100 mg/m3
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL: TWA 5 mg/m3
Measurement methods: NIOSH 5005
Physical description: Colorless to yellow, crystalline solid with a characteristic odor. [Note: Commercial pesticide products may be dyed blue.]
Incompatibilities and reactivities: Strong oxidizers, strong acids, oxidizable materials
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, muc memb; derm; Antabuse-like effects TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','30eefa35ba65094f1974710fee57fa5bf1ef2e3527f320cb23911fd627a2aba1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0613-tin','Tin','September 2007, third printing','Publication 2005-149, PDF page 338',NULL,'7440-31-5','Tin',NULL,'NIOSH 7300, 7301, 7303 OSHA ID121, ID206','Metallic tin, Tin flake, Tin metal, Tin powder','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 338.
Formula: Sn
RTECS: XP7320000
IDLH: 100 mg/m3 (as Sn)
Exposure limits: NIOSH REL*: TWA 2 mg/m3 OSHA PEL*: TWA 2 mg/m3 [*Note: The REL and PEL also apply to other inorganic tin compounds (as Sn) except tin oxides.]
Measurement methods: NIOSH 7300, 7301, 7303 OSHA ID121, ID206
Physical description: Gray to almost silver-white, ductile, malleable, lustrous solid.
Incompatibilities and reactivities: Chlorine, turpentine, acids, alkalis
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, resp sys; in animals: vomit, diarr, para with musc twitch TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','76518a38a270f8ad259f2b7f00e9ecd71d7b7b50bbf0ef97a81645c1a8debf21',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0614-tin-organic-compounds-as-sn','Tin (organic compounds, as Sn)','September 2007, third printing','Publication 2005-149, PDF page 338',NULL,NULL,'Tin (organic compounds, as Sn)',NULL,'NIOSH 5504','Synonyms vary depending upon the specific organic tin compound. [Note: Also see specific listing for Cyhexatin.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 338.
IDLH: 25 mg/m3 (as Sn)
Exposure limits: NIOSH REL*: TWA 0.1 mg/m3 [skin] [*Note: The REL applies to all organic tin compounds except Cyhexatin.] OSHA PEL*: TWA 0.1 mg/m3 [*Note: The PEL applies to all organic tin compounds.]
Measurement methods: NIOSH 5504
Physical description: Appearance and odor vary depending upon the specific organic tin compound.
Incompatibilities and reactivities: Varies
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; head, dizz; psycho-neurologic dist; sore throat, cough; abdom pain, vomit; urine retention; paresis, focal anes; skin burns, pruritus; in animals: hemolysis; hepatic nec; kidney damage TO: Eyes, skin, resp sys, CNS, liver, kidneys, urinary tract, blood
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f8bf1c36c9da67c0aa006f3c49251d27de098493e2e56efcf1619f3181b83a09',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0615-tin-ii-oxide-as-sn','Tin(II) oxide (as Sn)','September 2007, third printing','Publication 2005-149, PDF page 339',NULL,'21651-19-4','Tin(II) oxide (as Sn)',NULL,'NIOSH 7300, 7301, 7303','Stannous oxide, Tin protoxide [Note: Also see specific listing for Tin(IV) oxide (as Sn).]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 339.
Formula: SnO
RTECS: XQ3700000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 2 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 7300, 7301, 7303
Physical description: Brownish-black powder.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Stannosis (benign pneumoconiosis): dysp, decr pulm func TO: Resp sys
First aid: Eye: Irr immed Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0447d7334974e931961b4e58213e7f5e149348a18cd2228e45c24bf021b035c8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0616-tin-iv-oxide-as-sn','Tin(IV) oxide (as Sn)','September 2007, third printing','Publication 2005-149, PDF page 339',NULL,'18282-10-5','Tin(IV) oxide (as Sn)',NULL,'NIOSH 7300, 7301, 7303','Stannic dioxide, Stannic oxide, White tin oxide [Note: Also see specific listing for Tin(II) oxide (as Sn).]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 339.
Formula: SnO2
RTECS: XQ4000000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 2 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 7300, 7301, 7303
Physical description: White or slightly gray powder.
Incompatibilities and reactivities: Chlorine trifluoride
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Stannosis (benign pneumoconiosis): dysp, decr pulm func TO: Resp sys
First aid: Eye: Irr immed Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8edd8e6868cb71009ea00692afddf82abeb6fe621b72f7a50b95a566c7a0175d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0617-titanium-dioxide','Titanium dioxide','September 2007, third printing','Publication 2005-149, PDF page 340',NULL,'13463-67-7','Titanium dioxide',NULL,'NIOSH S385 (II-3)','Rutile, Titanium oxide, Titanium peroxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 340.
Formula: TiO2
RTECS: XR2275000
IDLH: Ca [5000 mg/m3]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL†: TWA 15 mg/m3
Measurement methods: NIOSH S385 (II-3)
Physical description: White, odorless powder.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh SY: Lung fib; [carc] TO: Resp sys [in animals: lung tumors]
First aid: Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7e3f6964e511c28b5750e7104b63df33320131c7e1a258595586a87c303df8bb',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0618-o-tolidine','o-Tolidine','September 2007, third printing','Publication 2005-149, PDF page 340',NULL,'119-93-7','o-Tolidine',NULL,'NIOSH 5013 OSHA 71','4,4''-Diamino-3,3''-dimethylbiphenyl; Diaminoditolyl; 3,3''-Dimethylbenzidine; 3,3''-Dimethyl-4,4''-diphenyldiamine; 3,3''-Tolidine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 340.
Formula: C14H16N2
RTECS: DD1225000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca C 0.02 mg/m3 [60-minute] [skin] See Appendix A See Appendix C OSHA PEL: See Appendix C
Measurement methods: NIOSH 5013 OSHA 71
Physical description: White to reddish crystals or powder. [Note: Darkens on exposure to air. Often used in paste or wet cake form. Used as a basis for many dyes.]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose; in animals: liver, kidney damage; [carc] TO: Eyes, resp sys, liver, kidneys [in animals: liver, bladder & mammary gland tumors]
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','47d1924c5be3d07a5a7e83d7d58ee82e4cc3af7a8b873f1c7593b226dc094978',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0619-toluene','Toluene','September 2007, third printing','Publication 2005-149, PDF page 341',NULL,'108-88-3','Toluene',NULL,'NIOSH 1500, 1501, 3800, 4000 OSHA 111','Methyl benzene, Methyl benzol, Phenyl methane, Toluol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 341.
Formula: C6H5CH3
RTECS: XS5250000
IDLH: 500 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (375 mg/m3) ST 150 ppm (560 mg/m3) OSHA PEL†: TWA 200 ppm C 300 ppm 500 ppm (10-minute maximum peak)
Measurement methods: NIOSH 1500, 1501, 3800, 4000 OSHA 111
Physical description: Colorless liquid with a sweet, pungent, benzene-like odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose; lass, conf, euph, dizz, head; dilated pupils, lac; anxi, musc ftg, insom; pares; derm; liver, kidney damage TO: Eyes, skin, resp sys, CNS, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7504f02f8926e4910700c9694ddd57b2ca86096d1328423cb212bd247d590ed3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0620-toluenediamine','Toluenediamine','September 2007, third printing','Publication 2005-149, PDF page 341',NULL,'25376-45-8; 95-80-7','Toluenediamine',NULL,'NIOSH 5516 OSHA 65','Diaminotoluene, Methylphenylene diamine, TDA, Toluenediamine isomers, Tolylenediamine [Note: Various isomers of TDA exist.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 341.
Formula: CH3C6H3(NH2)2
RTECS: XS9445000; XS9625000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca (all isomers) See Appendix A OSHA PEL: none
Measurement methods: NIOSH 5516 OSHA 65
Physical description: Colorless to brown, needle-shaped crystals or powder. [Note: Tends to darken on storage and exposure to air. Properties given are for 2,4-TDA.]
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; derm; ataxia, tacar, nau, vomit, convuls, resp depres; methemo, cyan, head, lass, dizz, bluish skin; liver inj; [carc] TO: Eyes, skin, resp sys, blood, CVS, liver [in animals: liver, skin & mammary gland tumors]
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a8e33b373516a303b24cdbe9c12fd412ce295437d925b5d2674ac75f0e419f8b',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0621-toluene-2-4-diisocyanate','Toluene-2,4-diisocyanate','September 2007, third printing','Publication 2005-149, PDF page 342',NULL,'584-84-9','Toluene-2,4-diisocyanate',NULL,'NIOSH 2535, 5521, 5522, 5525 OSHA 18, 33, 42','TDI; 2,4-TDI; 2,4-Toluene diisocyanate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 342.
Formula: CH3C6H3(NCO)2
RTECS: CZ6300000
IDLH: Ca [2.5 ppm]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL†: C 0.02 ppm (0.14 mg/m3)
Measurement methods: NIOSH 2535, 5521, 5522, 5525 OSHA 18, 33, 42
Physical description: Colorless to pale-yellow solid or liquid (above 71°F) with a sharp, pungent odor.
Incompatibilities and reactivities: Strong oxidizers, water, acids, bases & amines (may cause foam & spatter); alcohols [Note: Reacts slowly with water to form carbon dioxide and polyureas.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; choke, paroxysmal cough; chest pain, retster soreness; nau, vomit, abdom pain; bron, bronchospasm, pulm edema; dysp, asthma; conj, lac; derm, skin sens; [carc] TO: Eyes, skin, resp sys [in animals: pancreas, liver, mammary gland, circulatory sys & skin tumors]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','435e536b5fe432aecb7c98dccb046953079bba8f530faa4eb4d1b6637f247e3d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0622-m-toluidine','m-Toluidine','September 2007, third printing','Publication 2005-149, PDF page 342',NULL,'108-44-1','m-Toluidine',NULL,'NIOSH 2002 OSHA 73','3-Amino-1-methylbenzene, 1-Aminophenylmethane, m-Aminotoluene, 3-Methylaniline, 3-Methylbenzenamine, 3-Toluidine, meta-Toluidine, m-Tolylamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 342.
Formula: CH3C6H4NH2
RTECS: XU2800000
IDLH: N.D.
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: none
Measurement methods: NIOSH 2002 OSHA 73
Physical description: Colorless to light-yellow liquid with an aromatic, amine-like odor. [Note: Used as a basis for many dyes.]
Incompatibilities and reactivities: Oxidizers, acids
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; derm; hema, methemo; cyan, nau, vomit, low BP, convuls; anemia, lass TO: Eyes, skin, blood, CVS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a5df9803cc0b7c1f7659f7ae94774eb4783a5e942279f5cc545c3df8323c72fa',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0623-o-toluidine','o-Toluidine','September 2007, third printing','Publication 2005-149, PDF page 343',NULL,'95-53-4','o-Toluidine',NULL,'NIOSH 2002, 2017, 8317 OSHA 73','o-Aminotoluene, 2-Aminotoluene, 1-Methyl-2-aminobenzene, o-Methylaniline, 2-Methylaniline, ortho-Toluidine, o-Tolylamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 343.
Formula: CH3C6H4NH2
RTECS: XU2975000
IDLH: Ca [50 ppm]
Exposure limits: NIOSH REL: Ca [skin] See Appendix A OSHA PEL: TWA 5 ppm (22 mg/m3) [skin]
Measurement methods: NIOSH 2002, 2017, 8317 OSHA 73
Physical description: Colorless to pale-yellow liquid with an aromatic, aniline-like odor.
Incompatibilities and reactivities: Strong oxidizers, nitric acid, bases
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes; anoxia, head, cyan; lass, dizz, drow; micro hema; eye burns; derm; [carc] TO: Eyes, skin, blood, kidneys, liver, CVS [bladder cancer]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6ff0994e5d9e300a1f55707fb2874772850a8fb5f713fdfd53279acac8bb58f2',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0624-p-toluidine','p-Toluidine','September 2007, third printing','Publication 2005-149, PDF page 343',NULL,'106-49-0','p-Toluidine',NULL,'NIOSH 2002 OSHA 73','4-Aminotoluene, 4-Methylaniline, 4-Methylbenzenamine, 4-Toluidine, para-Toluidine, p-Tolylamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 343.
Formula: CH3C6H4NH2
RTECS: XU3150000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL†: none
Measurement methods: NIOSH 2002 OSHA 73
Physical description: White solid with an aromatic odor. [Note: Used as a basis for many dyes.]
Incompatibilities and reactivities: Oxidizers, acids
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; derm; hema, methemo; cyan, nau, vomit, low BP, convuls; anemia, lass; [carc] TO: Eyes, skin, blood, CVS [in animals: liver tumors]
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3573b8aa5171557fa96a441c9c0fbbb239402812c8b0fae8d9b969ec98715568',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0625-tributyl-phosphate','Tributyl phosphate','September 2007, third printing','Publication 2005-149, PDF page 344',NULL,'126-73-8','Tributyl phosphate',NULL,'NIOSH 5034','Butyl phosphate, TBP, Tributyl ester of phosphoric acid, Tri-n-butyl phosphate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 344.
Formula: (CH3[CH2]3O)3PO
RTECS: TC7700000
IDLH: 30 ppm
Exposure limits: NIOSH REL: TWA 0.2 ppm (2.5 mg/m3) OSHA PEL†: TWA 5 mg/m3
Measurement methods: NIOSH 5034
Physical description: Colorless to pale-yellow, odorless liquid.
Incompatibilities and reactivities: Alkalis, oxidizers, water, moist air
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys, head; nau TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b9fe4051854986864f2b4a419e8a54f450a95a4cd15ec189376529dbc29f9f88',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0626-trichloroacetic-acid','Trichloroacetic acid','September 2007, third printing','Publication 2005-149, PDF page 344',NULL,'76-03-9','Trichloroacetic acid',NULL,'OSHA PV2017','TCA, Trichloroethanoic acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 344.
Formula: CCl3COOH
RTECS: AJ7875000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1 ppm (7 mg/m3) OSHA PEL†: none
Measurement methods: OSHA PV2017
Physical description: Colorless to white, crystalline solid with a sharp, pungent odor.
Incompatibilities and reactivities: Moisture, iron, zinc, aluminum, strong oxidizers [Note: Decomposes on heating to form phosgene & hydrogen chloride. Corrosive to metals.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat, resp sys; cough, dysp, delayed pulm edema; eye, skin burns; derm; salv, vomit, diarr TO: Eyes, skin, resp sys, GI tract
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','854a24f777b8e64bc1250db69f092b5a4a7b5eb7bf24ee0ef871f2fa6616b2b5',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0627-1-2-4-trichlorobenzene','1,2,4-Trichlorobenzene','September 2007, third printing','Publication 2005-149, PDF page 345',NULL,'120-82-1','1,2,4-Trichlorobenzene',NULL,'NIOSH 5517','unsym-Trichlorobenzene; 1,2,4-Trichlorobenzol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 345.
Formula: C6H3Cl3
RTECS: DC2100000
IDLH: N.D.
Exposure limits: NIOSH REL: C 5 ppm (40 mg/m3) OSHA PEL†: none
Measurement methods: NIOSH 5517
Physical description: Colorless liquid or crystalline solid (below 63°F) with an aromatic odor.
Incompatibilities and reactivities: Acids, acid fumes, oxidizers, steam
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, muc memb; in animals: liver, kidney damage; possible terato effects TO: Eyes, skin, resp sys, liver, repro sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','75a71f8b9ecb103ba5929fbd05c3ac55241306d761833f07cc0407eb3ebfd957',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0628-1-1-2-trichloroethane','1,1,2-Trichloroethane','September 2007, third printing','Publication 2005-149, PDF page 345',NULL,'79-00-5','1,1,2-Trichloroethane',NULL,'NIOSH 1003 OSHA 11','Ethane trichloride, β-Trichloroethane, Vinyl trichloride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 345.
Formula: CHCl2CH2Cl
RTECS: KJ3150000
IDLH: Ca [100 ppm]
Exposure limits: NIOSH REL: Ca TWA 10 ppm (45 mg/m3) [skin] See Appendix A See Appendix C (Chloroethanes) OSHA PEL: TWA 10 ppm (45 mg/m3) [skin]
Measurement methods: NIOSH 1003 OSHA 11
Physical description: Colorless liquid with a sweet, chloroform-like odor.
Incompatibilities and reactivities: Strong oxidizers & caustics; chemically-active metals (such as aluminum, magnesium powders, sodium & potassium)
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose; CNS depres; liver, kidney damage; derm; [carc] TO: Eyes, resp sys, CNS, liver, kidneys [in animals: liver cancer]
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9442ed6f876645ba0d2ac92ff9d3556f9999068e43570f6f38557e5ca27908a0',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0629-trichloroethylene','Trichloroethylene','September 2007, third printing','Publication 2005-149, PDF page 346',NULL,'79-01-6','Trichloroethylene',NULL,'NIOSH 1022, 3800 OSHA 1001','Ethylene trichloride, TCE, Trichloroethene, Trilene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 346.
Formula: ClCH=CCl2
RTECS: KX4550000
IDLH: Ca [1000 ppm]
Exposure limits: NIOSH REL: Ca See Appendix A See Appendix C OSHA PEL†: TWA 100 ppm C 200 ppm 300 ppm (5-minute maximum peak in any 2 hours)
Measurement methods: NIOSH 1022, 3800 OSHA 1001
Physical description: Colorless liquid (unless dyed blue) with a chloroform-like odor.
Incompatibilities and reactivities: Strong caustics & alkalis; chemically-active metals (such as barium, lithium, sodium, magnesium, titanium & beryllium)
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin; head, vis dist, lass, dizz, tremor, drow, nau, vomit; derm; card arrhy, pares; liver inj; [carc] TO: Eyes, skin, resp sys, heart, liver, kidneys, CNS [in animals: liver & kidney cancer]
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2b54228b0cd439583db09fcc05a2427c0c8499f641cf94908520ad686a444dbe',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0630-trichloronaphthalene','Trichloronaphthalene','September 2007, third printing','Publication 2005-149, PDF page 346',NULL,'1321-65-9','Trichloronaphthalene',NULL,'NIOSH S128 (II-2)','Halowax®, Nibren wax, Seekay wax','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 346.
Formula: C10H5Cl3
RTECS: QK4025000
IDLH: See Appendix F
Exposure limits: NIOSH REL: TWA 5 mg/m3 [skin] OSHA PEL: TWA 5 mg/m3 [skin]
Measurement methods: NIOSH S128 (II-2)
Physical description: Colorless to pale-yellow solid with an aromatic odor.
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Anor, nau; dizz; jaun, liver inj TO: Liver
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c1cf91ba6bb53f6b5c46f5a768105be765a646331411dca85991e87d8743b625',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0631-1-2-3-trichloropropane','1,2,3-Trichloropropane','September 2007, third printing','Publication 2005-149, PDF page 347',NULL,'96-18-4','1,2,3-Trichloropropane',NULL,'NIOSH 1003 OSHA 7','Allyl trichloride, Glycerol trichlorohydrin, Glyceryl trichlorohydrin, Trichlorohydrin','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 347.
Formula: CH2ClCHClCH2Cl
RTECS: TZ9275000
IDLH: Ca [100 ppm]
Exposure limits: NIOSH REL: Ca TWA 10 ppm (60 mg/m3) [skin] See Appendix A OSHA PEL†: TWA 50 ppm (300 mg/m3)
Measurement methods: NIOSH 1003 OSHA 7
Physical description: Colorless liquid with a chloroform-like odor.
Incompatibilities and reactivities: Chemically-active metals, strong caustics & oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, nose, throat; CNS depres; in animals: liver, kidney inj; [carc] TO: Eyes, skin, resp sys, CNS, liver, kidneys [in animals: forestomach, liver & mammary gland cancer]
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','51a51aef9467dfb56c730248304af668dbe07a2cdbd5d8cabbe7674e68cd2fa6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0632-1-1-2-trichloro-1-2-2-trifluoroethane','1,1,2-Trichloro-1,2,2-trifluoroethane','September 2007, third printing','Publication 2005-149, PDF page 347',NULL,'76-13-1','1,1,2-Trichloro-1,2,2-trifluoroethane',NULL,'NIOSH 1020 OSHA 113','Chlorofluorocarbon-113, CFC-113, Freon® 113, Genetron® 113, Halocarbon 113, Refrigerant 113, TTE','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 347.
Formula: CCl2FCClF2
RTECS: KJ4000000
IDLH: 2000 ppm
Exposure limits: NIOSH REL: TWA 1000 ppm (7600 mg/m3) ST 1250 ppm (9500 mg/m3) OSHA PEL†: TWA 1000 ppm (7600 mg/m3)
Measurement methods: NIOSH 1020 OSHA 113
Physical description: Colorless to water-white liquid with an odor like carbon tetrachloride at high concentrations. [Note: A gas above 118°F.]
Incompatibilities and reactivities: Chemically-active metals such as calcium, powdered aluminum, zinc, magnesium & beryllium [Note: Decomposes if in contact with alloys containing >2% magnesium.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit skin, throat, drow, derm; CNS depres; in animals: card arrhy, narco TO: Skin, heart, CNS, CVS
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6733d64f67bd7bddb65385fa8333591a90dd7d4bf0962399da37a58526c84549',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0633-triethylamine','Triethylamine','September 2007, third printing','Publication 2005-149, PDF page 348',NULL,'121-44-8','Triethylamine',NULL,'NIOSH S152 (II-3) OSHA PV2060','TEA','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 348.
Formula: (C2H5)3N
RTECS: YE0175000
IDLH: 200 ppm
Exposure limits: NIOSH REL: See Appendix D OSHA PEL†: TWA 25 ppm (100 mg/m3)
Measurement methods: NIOSH S152 (II-3) OSHA PV2060
Physical description: Colorless liquid with a strong, ammonia-like odor.
Incompatibilities and reactivities: Strong oxidizers, strong acids, chlorine, hypochlorite, halogenated compounds
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; in animals: myocardial, kidney, liver damage TO: Eyes, skin, resp sys, CVS, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c7ab5523ae68de5e0cb9ea0b99e4c643d3193b6ae2c9f01d14d55451d6fe2a18',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0634-trifluorobromomethane','Trifluorobromomethane','September 2007, third printing','Publication 2005-149, PDF page 348',NULL,'75-63-8','Trifluorobromomethane',NULL,'NIOSH 1017','Bromotrifluoromethane, Fluorocarbon 1301, Freon® 13B1, Halocarbon 13B1, Halon® 1301, Monobromotrifluoromethane, Refrigerant 13B1, Trifluoromonobromomethane','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 348.
Formula: CBrF3
RTECS: PA5425000
IDLH: 40,000 ppm
Exposure limits: NIOSH REL: TWA 1000 ppm (6100 mg/m3) OSHA PEL: TWA 1000 ppm (6100 mg/m3)
Measurement methods: NIOSH 1017
Physical description: Colorless, odorless gas. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Chemically-active metals (such as calcium, powdered aluminum, zinc, and magnesium)
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Dizz; card arrhy; liquid: frostbite TO: CNS, heart
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2fa8199012085a455622a519bd5139654028d5ce380bb1c79c19fabf4c34eb78',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0635-trimellitic-anhydride','Trimellitic anhydride','September 2007, third printing','Publication 2005-149, PDF page 349',NULL,'552-30-7','Trimellitic anhydride',NULL,'NIOSH 5036 OSHA 98','1,2,4-Benzenetricarboxylic anhydride; 4-Carboxyphthalic anhydride; TMA; TMAN; Trimellic acid anhydride [Note: TMA is also a synonym for Trimethylamine.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 349.
Formula: C9H4O5
RTECS: DC2050000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 0.005 ppm (0.04 mg/m3) Should be handled in the workplace as an extremely toxic substance. OSHA PEL†: none
Measurement methods: NIOSH 5036 OSHA 98
Physical description: Colorless solid.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, resp sys; pulm edema, resp sens; rhinitis, asthma, cough, wheez, dysp, mal, fever, musc aches, sneez TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f999115cfcedcaa2cd795f5cf764c3b21a7a97223ca274ce96afda7dbaf53fd3',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0636-trimethylamine','Trimethylamine','September 2007, third printing','Publication 2005-149, PDF page 349',NULL,'75-50-3','Trimethylamine',NULL,'OSHA PV2060','N,N-Dimethylmethanamine; TMA [Note: May be used in an aqueous solution (typically 25%, 30%, or 40% TMA.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 349.
Formula: (CH3)3N
RTECS: PA0350000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 ppm (24 mg/m3) OSHA PEL†: none ST 15 ppm (36 mg/m3)
Measurement methods: OSHA PV2060
Physical description: Colorless gas with a fishy, amine odor. [Note: A liquid below 37°F. Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Strong oxidizers (including bromine), ethylene oxide, nitrosating agents (e.g., sodium nitrite), mercury, strong acids [Note: Corrosive to many metals (e.g., zinc, brass, aluminum, copper).]
Exposure routes, symptoms, and target organs: ER: Inh, Ing (solution), Con SY: Irrit eyes, skin, nose, throat, resp sys; cough, dysp, delayed pulm edema; blurred vision, corn nec; skin burns; liquid: frostbite TO: Eyes, skin, resp sys
First aid: Eye: Irr immed (liquid/solution)/Frostbite Skin: Water flush immed (liquid/solution)/Frostbite Breath: Resp support Swallow: Medical attention immed (solution)','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','07dfc2ad5183252bf20000b656b4a8871bb12fe595324557bff5579a1a869707',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0637-1-2-3-trimethylbenzene','1,2,3-Trimethylbenzene','September 2007, third printing','Publication 2005-149, PDF page 350',NULL,'526-73-8','1,2,3-Trimethylbenzene',NULL,'OSHA PV2091','Hemellitol [Note: Hemimellitene is a mixture of the 1,2,3-isomer with up to 10% of related aromatics such as the 1,2,4-isomer.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 350.
Formula: C6H3(CH3)3
RTECS: DC3300000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 25 ppm (125 mg/m3) OSHA PEL†: none
Measurement methods: OSHA PV2091
Physical description: Clear, colorless liquid with a distinctive, aromatic odor.
Incompatibilities and reactivities: Oxidizers, nitric acid
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat, resp sys; bron; hypochromic anemia; head, drow, lass, dizz, nau, inco; vomit, conf; chemical pneu (aspir liquid) TO: Eyes, skin, resp sys, CNS, blood
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c3d6b0c56264972a6f80a8594ebb8a61722d4a04d78f086a5b83136fa96354c6',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0638-1-2-4-trimethylbenzene','1,2,4-Trimethylbenzene','September 2007, third printing','Publication 2005-149, PDF page 350',NULL,'95-63-6','1,2,4-Trimethylbenzene',NULL,'OSHA PV2091','Asymetrical trimethylbenzene, psi-Cumene, Pseudocumene [Note: Hemimellitene is a mixture of the 1,2,3-isomer with up to 10% of related aromatics such as the 1,2,4-isomer.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 350.
Formula: C6H3(CH3)3
RTECS: DC3325000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 25 ppm (125 mg/m3) OSHA PEL†: none
Measurement methods: OSHA PV2091
Physical description: Clear, colorless liquid with a distinctive, aromatic odor.
Incompatibilities and reactivities: Oxidizers, nitric acid
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat, resp sys; bron; hypochromic anemia; head, drow, lass, dizz, nau, inco; vomit, conf; chemical pneu (aspir liquid) TO: Eyes, skin, resp sys, CNS, blood
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ba1354d80e5f8d69c3bd88e7db662b03ebf374d947410f57d2efcfaece565f8b',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0639-1-3-5-trimethylbenzene','1,3,5-Trimethylbenzene','September 2007, third printing','Publication 2005-149, PDF page 351',NULL,'108-67-8','1,3,5-Trimethylbenzene',NULL,'OSHA PV2091','Mesitylene, Symmetrical trimethylbenzene, sym-Trimethylbenzene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 351.
Formula: C6H3(CH3)3
RTECS: OX6825000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 25 ppm (125 mg/m3) OSHA PEL†: none
Measurement methods: OSHA PV2091
Physical description: Clear, colorless liquid with a distinctive, aromatic odor.
Incompatibilities and reactivities: Oxidizers, nitric acid
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat, resp sys; bron; hypochromic anemia; head, drow, lass, dizz, nau, inco; vomit, conf; chemical pneu (aspir liquid) TO: Eyes, skin, resp sys, CNS, blood
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3ad9eb6e04021adbf53370ac418fe782be1518f144512c78805d171154ad3bfa',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0640-trimethyl-phosphite','Trimethyl phosphite','September 2007, third printing','Publication 2005-149, PDF page 351',NULL,'121-45-9','Trimethyl phosphite',NULL,'None available','Methyl phosphite, Trimethoxyphosphine, Trimethyl ester of phosphorous acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 351.
Formula: (CH3O)3P
RTECS: TH1400000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 2 ppm (10 mg/m3) OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless liquid with a distinctive, pungent odor.
Incompatibilities and reactivities: Magnesium perchlorate, water [Note: Reacts (hydrolyzes) with water.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; derm; in animals: terato effects TO: Eyes, skin, resp sys, repro sys
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','b1313b6ab030d4496a897aadc7a9ab4a10314e8a75d6487c9a1d6faa0e851201',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0641-2-4-6-trinitrotoluene','2,4,6-Trinitrotoluene','September 2007, third printing','Publication 2005-149, PDF page 352',NULL,'118-96-7','2,4,6-Trinitrotoluene',NULL,'OSHA 44','1-Methyl-2,4,6-trinitrobenzene; TNT; Trinitrotoluene; sym-Trinitrotoluene; Trinitrotoluol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 352.
Formula: CH3C6H2(NO2)3
RTECS: XU0175000
IDLH: 500 mg/m3
Exposure limits: NIOSH REL: TWA 0.5 mg/m3 [skin] OSHA PEL†: TWA 1.5 mg/m3 [skin]
Measurement methods: OSHA 44
Physical description: Colorless to pale-yellow, odorless solid or crushed flakes.
Incompatibilities and reactivities: Strong oxidizers, ammonia, strong alkalis, combustible materials, heat [Note: Rapid heating will result in detonation.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit skin, muc memb; liver damage, jaun; cyan; sneez; cough, sore throat; peri neur, musc pain; kidney damage; cataract; sens derm; leucyt; anemia; card irreg TO: Eyes, skin, resp sys, blood, liver, CVS, CNS, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','8385a51f9d003165dcc3ec6859bfb7bb5a25f5cbf0510cdf222a8264cb5905bc',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0642-triorthocresyl-phosphate','Triorthocresyl phosphate','September 2007, third printing','Publication 2005-149, PDF page 352',NULL,'78-30-8','Triorthocresyl phosphate',NULL,'NIOSH 5037','TCP, TOCP, Tri-o-cresyl ester of phosphoric acid, Tri-o-cresyl phosphate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 352.
Formula: (CH3C6H40)3PO
RTECS: TD0350000
IDLH: 40 mg/m3
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 [skin] OSHA PEL†: TWA 0.1 mg/m3
Measurement methods: NIOSH 5037
Physical description: Colorless to pale-yellow, odorless liquid or solid (below 52°F).
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: GI dist; peri neur; cramps in calves, pares in feet or hands; weak feet, wrist drop, para TO: PNS, CNS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','798d8bb57595e502a0361301ad3a9f635098326f2bb4cb3f996d3797b5c78da1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0643-triphenylamine','Triphenylamine','September 2007, third printing','Publication 2005-149, PDF page 353',NULL,'603-34-9','Triphenylamine',NULL,'None available','N,N-Diphenylaniline; N,N-Diphenylbenzenamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 353.
Formula: (C6H5)3N
RTECS: YK2680000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 5 mg/m3 OSHA PEL†: none
Measurement methods: None available
Physical description: Colorless solid.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: In animals: irrit skin TO: Skin
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a9fa9a538bc944f48cf1c662a6df84e98f1149690faabfa65a2849264b2c2669',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0644-triphenyl-phosphate','Triphenyl phosphate','September 2007, third printing','Publication 2005-149, PDF page 353',NULL,'115-86-6','Triphenyl phosphate',NULL,'NIOSH 5038','Phenyl phosphate, TPP, Triphenyl ester of phosphoric acid','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 353.
Formula: (C6H5O)3PO
RTECS: TC8400000
IDLH: 1000 mg/m3
Exposure limits: NIOSH REL: TWA 3 mg/m3 OSHA PEL: TWA 3 mg/m3
Measurement methods: NIOSH 5038
Physical description: Colorless, crystalline powder with a phenol-like odor.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing SY: Minor changes in blood enzymes; in animals: musc weak, para TO: Blood, PNS
First aid: Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','44e172c6fcb831b048a2caa8b49730d04071e50a4532ec6db75c72e4ed872fee',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0645-tungsten','Tungsten','September 2007, third printing','Publication 2005-149, PDF page 354',NULL,'7440-33-7','Tungsten',NULL,'NIOSH 7074, 7300, 7301 OSHA ID213','Tungsten metal, Wolfram','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 354.
Formula: W
RTECS: YO7175000
IDLH: N.D.
Exposure limits: NIOSH REL*: TWA 5 mg/m3 ST 10 mg/m3 [*Note: The REL also applies to other insoluble tungsten compounds (as W).] OSHA PEL†: none
Measurement methods: NIOSH 7074, 7300, 7301 OSHA ID213
Physical description: Hard, brittle, steel-gray to tin-white solid.
Incompatibilities and reactivities: Bromine trifluoride, chlorine trifluoride, fluorine, iodine pentafluoride
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; diffuse pulm fib; loss of appetite, nau, cough; blood changes TO: Eyes, skin, resp sys, blood
First aid: Eye: Irr immed Skin: Soap wash Breath: Fresh air Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','55816086b03ca46c9e4c40f2c777044bf054d3719fb3cddf4c7972ddf9fed3c7',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0646-tungsten-soluble-compounds-as-w','Tungsten (soluble compounds, as W)','September 2007, third printing','Publication 2005-149, PDF page 354',NULL,NULL,'Tungsten (soluble compounds, as W)',NULL,'NIOSH 7074, 7300, 7301 OSHA ID213','Synonyms vary depending upon the specific soluble tungsten compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 354.
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1 mg/m3 ST 3 mg/m3 OSHA PEL†: none
Measurement methods: NIOSH 7074, 7300, 7301 OSHA ID213
Physical description: Appearance and odor vary depending upon the specific soluble tungsten compound.
Incompatibilities and reactivities: Varies
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; in animals: CNS disturbances; diarr; resp failure; behavioral, body weight, blood changes TO: Eyes, skin, resp sys, CNS, GI tract
First aid: Eye: Irr immed Skin: Water wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c7e4bb95845900b917503004b28856c63753924207a1c225a436fc499160c37c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0647-tungsten-carbide-cemented','Tungsten carbide (cemented)','September 2007, third printing','Publication 2005-149, PDF page 355',NULL,'11107-01-0; 12718-69-3; 37329-49-0','Tungsten carbide (cemented)',NULL,'None available','Cemented tungsten carbide, Cemented WC, Hard metal [Note: The tungsten carbide (WC) content is generally 85-95% & the cobalt content is generally 5-15%.] [1: 85% WC, 15% Co; 2: 92% WC, 8% Co; 3: 78% WC, 14% Co, 8% Ti]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 355.
Formula: WC/Co/Ni/Ti
RTECS: YO7350000; YO7525000; YO7700000
IDLH: N.D.
Exposure limits: NIOSH REL: See Appendix C OSHA PEL†: See Appendix C
Measurement methods: None available
Physical description: A mixture of tungsten carbide, cobalt, and sometimes other metals & metal oxides or carbides.
Incompatibilities and reactivities: Tungsten carbide: Fluorine, chlorine trifluoride, oxides of nitrogen, lead dioxide
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, resp sys; possible skin sens to cobalt, nickel; diffuse pulm fib; loss of appetite, nau, cough; blood changes TO: Eyes, skin, resp sys, blood
First aid: Eye: Irr immed Skin: Soap wash Breath: Fresh air Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','aa69e724001b3b6278121593c5e6e4dfeb01687e95dc4ec1b8853dac65f6a672',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0648-turpentine','Turpentine','September 2007, third printing','Publication 2005-149, PDF page 355',NULL,'8006-64-2','Turpentine',NULL,'NIOSH 1551','Gumspirits, Gum turpentine, Spirits of turpentine, Steam distilled turpentine, Sulfate wood turpentine, Turps, Wood turpentine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 355.
Formula: C10H16 (approx)
RTECS: YO8400000
IDLH: 800 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (560 mg/m3) OSHA PEL: TWA 100 ppm (560 mg/m3)
Measurement methods: NIOSH 1551
Physical description: Colorless liquid with a characteristic odor.
Incompatibilities and reactivities: Strong oxidizers, chlorine, chromic anhydride, stannic chloride, chromyl chloride
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; head, dizz, convuls; skin sens; hema, prot; kidney damage; abdom pain, nau, vomit, diarr; chemical pneu (aspir liquid) TO: Eyes, skin, resp sys, CNS, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0c66b291168ee3460762db10dacad7d3878f10e081c580081c18a85373fe21b4',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0649-1-undecanethiol','1-Undecanethiol','September 2007, third printing','Publication 2005-149, PDF page 356',NULL,'5332-52-5','1-Undecanethiol',NULL,'None available','Undecyl mercaptan','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 356.
Formula: CH3(CH2)10SH
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.5 ppm (3.9 mg/m3) [15-minute] OSHA PEL: none
Measurement methods: None available
Physical description: Liquid.
Incompatibilities and reactivities: Oxidizers, reducing agents, strong acids & bases, alkali metals
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, resp sys; conf, dizz, head, drow, nau, vomit, lass, convuls TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','f2bf0ed7f5ff144735337a50969f2dfd449b358ff4e0eb72d61c2ef8e8eb0e48',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0650-uranium-insoluble-compounds-as-u','Uranium (insoluble compounds, as U)','September 2007, third printing','Publication 2005-149, PDF page 356',NULL,'7440-61-1','Uranium (insoluble compounds, as U)',NULL,'None available','Uranium metal: Uranium I Synonyms of other insoluble uranium compounds vary depending upon the specific compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 356.
Formula: U (metal)
RTECS: YR3490000
IDLH: Ca [10 mg/m3 (as U)]
Exposure limits: NIOSH REL: Ca TWA 0.2 mg/m3 ST 0.6 mg/m3 See Appendix A OSHA PEL†: TWA 0.25 mg/m3
Measurement methods: None available
Physical description: Metal: Silver-white, malleable, ductile, lustrous solid. [Note: Weakly radioactive.]
Incompatibilities and reactivities: Carbon dioxide, carbon tetrachloride, nitric acid, fluorine [Note: Complete coverage of uranium metal scrap with oil is essential for prevention of fire.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Derm; kidney damage; blood changes; [carc]; in animals: lung, lymph node damage; [carc] Potential for cancer is a result of alpha-emitting properties & radioactive decay products (e.g., radon). TO: Skin, kidneys, bone marrow, lymphatic sys [lung cancer]
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','e3b61720acbb99192d0e9d703b9b176c3f860562a420fb94880381dc08108e3c',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0651-uranium-soluble-compounds-as-u','Uranium (soluble compounds, as U)','September 2007, third printing','Publication 2005-149, PDF page 357',NULL,NULL,'Uranium (soluble compounds, as U)',NULL,'None available','Synonyms vary depending upon the specific soluble uranium compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 357.
IDLH: Ca [10 mg/m3 (as U)]
Exposure limits: NIOSH REL: Ca TWA 0.05 mg/m3 See Appendix A OSHA PEL: TWA 0.05 mg/m3
Measurement methods: None available
Physical description: Appearance and odor vary depending upon the specific soluble uranium compound.
Incompatibilities and reactivities: Uranyl nitrate: combustibles; Uranium hexafluoride: water
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Lac, conj; short breath, cough, chest rales; nau, vomit; skin burns; RBC, casts in urine; prot; high BUN; [carc] Potential for cancer is a result of alpha-emitting properties & radioactive decay products (e.g., radon). TO: Resp sys, blood, liver, kidneys, lymphatic sys, skin, bone marrow [lung cancer]
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c8c21a869ef5c321cd8617d56c70cfa0e1e5eb07a360956911ab03e8bde98639',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0652-n-valeraldehyde','n-Valeraldehyde','September 2007, third printing','Publication 2005-149, PDF page 357',NULL,'110-62-3','n-Valeraldehyde',NULL,'NIOSH 2018, 2536 OSHA 85','Amyl aldehyde, Pentanal, Valeral, Valeraldehyde, Valeric aldehyde','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 357.
Formula: CH3(CH2)3CHO
RTECS: YV3600000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 50 ppm (175 mg/m3) See Appendix C (Aldehydes) OSHA PEL†: none
Measurement methods: NIOSH 2018, 2536 OSHA 85
Physical description: Colorless liquid with a strong, acrid, pungent odor.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6f4ca70fe299a1341e12431d2da25ab9376d0940043e18ea3afcb5e8794658f4',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0653-vanadium-dust','Vanadium dust','September 2007, third printing','Publication 2005-149, PDF page 358',NULL,'1314-62-1','Vanadium dust',NULL,'NIOSH 7300, 7301, 7303, 7504, 9102 OSHA ID185','Divanadium pentoxide dust, Vanadic anhydride dust, Vanadium oxide dust, Vanadium pentaoxide dust. Other synonyms vary depending upon the specific vanadium compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 358.
Formula: V2O5
RTECS: YW2450000
IDLH: 35 mg/m3 (as V)
Exposure limits: NIOSH REL*: C 0.05 mg V/m3 [15-minute] [*Note: The REL applies to all vanadium compounds except Vanadium metal and Vanadium carbide (see Ferrovanadium dust).] OSHA PEL†: C 0.5 mg V2O5/m3 (resp)
Measurement methods: NIOSH 7300, 7301, 7303, 7504, 9102 OSHA ID185
Physical description: Yellow-orange powder or dark-gray, odorless flakes dispersed in air.
Incompatibilities and reactivities: Lithium, chlorine trifluoride
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, throat; green tongue, metallic taste, eczema; cough; fine rales, wheez, bron, dysp TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','5e392a70b4069024cd02b8e54b59d0e7c62e14acbe653c8e3d293c95ba386a5b',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0654-vanadium-fume','Vanadium fume','September 2007, third printing','Publication 2005-149, PDF page 358',NULL,'1314-62-1','Vanadium fume',NULL,'NIOSH 7300, 7301, 7303, 7504 OSHA ID185','Divanadium pentoxide fume, Vanadic anhydride fume, Vanadium oxide fume, Vanadium pentaoxide fume. Other synonyms vary depending upon the specific vanadium compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 358.
Formula: V2O5
RTECS: YW2460000
IDLH: 35 mg/m3 (as V)
Exposure limits: NIOSH REL: C 0.05 mg V/m3 [15-minute] OSHA PEL†: C 0.1 mg V2O5/m3
Measurement methods: NIOSH 7300, 7301, 7303, 7504 OSHA ID185
Physical description: Finely divided particulate dispersed in air.
Incompatibilities and reactivities: Lithium, chlorine trifluoride
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, throat; green tongue, metallic taste; cough, fine rales, wheez, bron, dysp; eczema TO: Eyes, skin, resp sys
First aid: Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2071f149bc52a1250990f663fa9d50c97bfd6c43ab697eb6a383cbf1b48402cd',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0655-vegetable-oil-mist','Vegetable oil mist','September 2007, third printing','Publication 2005-149, PDF page 359',NULL,'68956-68-3','Vegetable oil mist',NULL,'NIOSH 0500, 0600','Vegetable mist','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 359.
RTECS: YX1850000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) TWA 5 mg/m3 (resp) OSHA PEL: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: An oil extracted from the seeds, fruit, or nuts of vegetables or other plant matter.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, resp sys; lac TO: Eyes, skin, resp sys Determine based on working conditions
First aid: Eye: Irr immed Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','a8aac4e57f192a9f02da5bd67ce4588974028135f0f7ba48b8c58901a66a11a7',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0656-vinyl-acetate','Vinyl acetate','September 2007, third printing','Publication 2005-149, PDF page 359',NULL,'108-05-4','Vinyl acetate',NULL,'NIOSH 1453 OSHA 51','1-Acetoxyethylene, Ethenyl acetate, Ethenyl ethanoate, VAC, Vinyl acetate monomer, Vinyl ethanoate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 359.
Formula: CH2=CHOOCCH3
RTECS: AK0875000
IDLH: N.D.
Exposure limits: NIOSH REL: C 4 ppm (15 mg/m3) [15-minute] OSHA PEL†: none
Measurement methods: NIOSH 1453 OSHA 51
Physical description: Colorless liquid with a pleasant, fruity odor. [Note: Raw material for many polyvinyl resins.]
Incompatibilities and reactivities: Acids, bases, silica gel, alumina, oxidizers, azo compounds, ozone [Note: Usually contains a stabilizer (e.g., hydroquinone or diphenylamine) to prevent polymerization.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, nose, throat; hoarseness, cough; loss of smell; eye burns, skin blisters TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','13109ec4169fd0e5c3d665c893d111e54ff9816730093ae740ea91dcbb2e7ab4',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0657-vinyl-bromide','Vinyl bromide','September 2007, third printing','Publication 2005-149, PDF page 360',NULL,'593-60-2','Vinyl bromide',NULL,'NIOSH 1009 OSHA 8','Bromoethene, Bromoethylene, Monobromoethylene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 360.
Formula: CH2=CHBr
RTECS: KU8400000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL†: none
Measurement methods: NIOSH 1009 OSHA 8
Physical description: Colorless gas or liquid (below 60°F) with a pleasant odor. [Note: Shipped as a liquefied compressed gas with 0.1% phenol added to prevent polymerization.]
Incompatibilities and reactivities: Strong oxidizers (e.g., perchlorates, peroxides, chlorates, permanganates & nitrates.) [Note: May polymerize in sunlight.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing (liquid), Con SY: Irrit eyes, skin; dizz, conf, inco, narco, nau, vomit; liquid: frostbite; [carc] TO: Eyes, skin, CNS, liver [in animals: liver & lymph node tumors]
First aid: Eye: Irr immed (liquid) Skin: Water flush immed (liquid) Breath: Resp support Swallow: Medical attention immed (liquid)','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','041bbf66d5874809c6b8e96b81ebaa2c39f78680395d186b2509933ed07fcaed',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0658-vinyl-chloride','Vinyl chloride','September 2007, third printing','Publication 2005-149, PDF page 360',NULL,'75-01-4','Vinyl chloride',NULL,'NIOSH 1007 OSHA 4, 75','Chloroethene, Chloroethylene, Ethylene monochloride, Monochloroethene, Monochloroethylene, VC, Vinyl chloride monomer (VCM)','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 360.
Formula: CH2=CHCl
RTECS: KU9625000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL: [1910.1017] TWA 1 ppm C 5 ppm [15-minute]
Measurement methods: NIOSH 1007 OSHA 4, 75
Physical description: Colorless gas or liquid (below 7°F) with a pleasant odor at high concentrations. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Copper, oxidizers, aluminum, peroxides, iron, steel [Note: Polymerizes in air, sunlight, or heat unless stabilized by inhibitors such as phenol. Attacks iron & steel in presence of moisture.]
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Lass; abdom pain, GI bleeding; enlarged liver; pallor or cyan of extremities; liquid: frostbite; [carc] TO: Liver, CNS, blood, resp sys, lymphatic sys [liver cancer]
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','62e72b8ba7074976cfb73d2ea4c452a445dff7987a0816a646666bab036abf05',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0659-vinyl-cyclohexene-dioxide','Vinyl cyclohexene dioxide','September 2007, third printing','Publication 2005-149, PDF page 361',NULL,'106-87-6','Vinyl cyclohexene dioxide',NULL,'OSHA PV2083','1-Epoxyethyl-3,4-epoxy-cyclohexane; 4-Vinylcyclohexene diepoxide; 4-Vinyl-1-cyclohexene dioxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 361.
Formula: C8H12O2
RTECS: RN8640000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca TWA 10 ppm (60 mg/m3) [skin] See Appendix A OSHA PEL†: none
Measurement methods: OSHA PV2083
Physical description: Colorless liquid.
Incompatibilities and reactivities: Alcohols, amines, water [Note: Slowly hydrolyzes in water.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: In animals: irrit eyes, skin, resp sys; testicular atrophy; leupen, nec thymus; skin sens; [carc] TO: Eyes, skin, resp sys, blood, thymus, repro sys [in animals: skin tumors]
First aid: Eye: Irr immed Skin: Water wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0531f3d99ca8d06cad6d1a4f8db1bfe190c199b344d6612cd7849549869b1b6d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0660-vinyl-fluoride','Vinyl fluoride','September 2007, third printing','Publication 2005-149, PDF page 361',NULL,'75-02-5','Vinyl fluoride',NULL,'None available','Fluoroethene, Fluoroethylene, Monofluoroethylene, Vinyl fluoride monomer','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 361.
Formula: CH2=CHF
RTECS: YZ3510000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1 ppm C 5 ppm [use 1910.1017] OSHA PEL: none
Measurement methods: None available
Physical description: Colorless gas with a faint, ethereal odor. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: None reported [Note: Inhibited with 0.2% terpenes to prevent polymerization.]
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Head, dizz, conf, inco, narco, nau, vomit; liquid: frostbite TO: CNS
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3ff6c2ca15c2d7ca12b35734eead623eba3d2a64c14f67d350ba7f65bd433858',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0661-vinylidene-chloride','Vinylidene chloride','September 2007, third printing','Publication 2005-149, PDF page 362',NULL,'75-35-4','Vinylidene chloride',NULL,'NIOSH 1015 OSHA 19','1,1-DCE; 1,1-Dichloroethene; 1,1-Dichloroethylene; VDC; Vinylidene chloride monomer; Vinylidene dichloride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 362.
Formula: CH2=CCl2
RTECS: KV9275000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL†: none
Measurement methods: NIOSH 1015 OSHA 19
Physical description: Colorless liquid or gas (above 89°F) with a mild, sweet, chloroform-like odor.
Incompatibilities and reactivities: Aluminum, sunlight, air, copper, heat [Note: Polymerization may occur if exposed to oxidizers, chlorosulfonic acid, nitric acid, or oleum. Inhibitors such as the monomethyl ether of hydroquinone are added to prevent polymerization.]
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, throat; dizz, head, nau, dysp; liver, kidney dist; pneu; [carc] TO: Eyes, skin, resp sys, CNS, liver, kidneys [in animals: liver & kidney tumors]
First aid: Eye: Irr immed Skin: Soap flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','95055fe3e40aa12f1137a1d853243b4f3d33d23d2acf9056577fd3667aec49fd',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0662-vinylidene-fluoride','Vinylidene fluoride','September 2007, third printing','Publication 2005-149, PDF page 362',NULL,'75-38-7','Vinylidene fluoride',NULL,'NIOSH 3800','Difluoro-1,1-ethylene; 1,1-Difluoroethene; 1,1-Difluoroethylene; Halocarbon 1132A; VDF; Vinylidene difluoride','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 362.
Formula: CH2=CF2
RTECS: KW0560000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 1 ppm C 5 ppm [use 1910.1017] OSHA PEL: none
Measurement methods: NIOSH 3800
Physical description: Colorless gas with a faint, ethereal odor. [Note: Shipped as a liquefied compressed gas.]
Incompatibilities and reactivities: Oxidizers, aluminum chloride [Note: Violent reaction with hydrogen chloride when heated under pressure.]
Exposure routes, symptoms, and target organs: ER: Inh, Con (liquid) SY: Dizz, head, nau; liquid: frostbite TO: CNS
First aid: Eye: Frostbite Skin: Frostbite Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7702a2718ac59d9b5885e5408e381c1e6be2456891ebaf2e1f22040022fd1244',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0663-vinyl-toluene','Vinyl toluene','September 2007, third printing','Publication 2005-149, PDF page 363',NULL,'25013-15-4','Vinyl toluene',NULL,'NIOSH 1501 OSHA 7','Ethenylmethylbenzene, Methylstyrene, Tolyethylene','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 363.
Formula: CH2=CHC6H4CH3
RTECS: WL5075000
IDLH: 400 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (480 mg/m3) OSHA PEL: TWA 100 ppm (480 mg/m3)
Measurement methods: NIOSH 1501 OSHA 7
Physical description: Colorless liquid with a strong, disagreeable odor.
Incompatibilities and reactivities: Oxidizers, peroxides, strong acids, iron or aluminum salts [Note: Usually inhibited with tert-butyl catechol to prevent polymerization.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; drow; in animals: narco TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap flush prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','c55ba96559fc600f719cfbf9aad9d30ae259ce71c27a3fad8ef34e785c17c5da',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0664-vm-p-naphtha','VM & P Naphtha','September 2007, third printing','Publication 2005-149, PDF page 363',NULL,'8032-32-4','VM & P Naphtha',NULL,'NIOSH 1550 OSHA 48','Ligroin, Painters naphtha, Petroleum ether, Petroleum spirit, Refined solvent naphtha, Varnish makers'' & painters'' naphtha','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 363.
RTECS: OI6180000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 350 mg/m3 C 1800 mg/m3 [15-minute] OSHA PEL†: none
Measurement methods: NIOSH 1550 OSHA 48
Physical description: Clear to yellowish liquid with a pleasant, aromatic odor.
Incompatibilities and reactivities: None reported [Note: VM&P Naphtha is a refined petroleum solvent predominantly C7-C11 which is typically 55% paraffins, 30% monocycloparaffins, 2% dicycloparaffins & 12% alklybenzenes.]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, upper resp sys; derm; CNS depres; chemical pneu (aspir liquid) TO: Eyes, skin, resp sys, CNS
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','0703a54a87e1b60a589531f7a0f5b712cd4a5bf2cddeeb08c4764bd694174e2d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0665-warfarin','Warfarin','September 2007, third printing','Publication 2005-149, PDF page 364',NULL,'81-81-2','Warfarin',NULL,'NIOSH 5002','3-(α-Acetonyl)-benzyl-4-hydroxycoumarin; 4-Hydroxy-3-(3-oxo-1-phenyl butyl)-2H-1-benzopyran-2-one; WARF','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 364.
Formula: C19H16O4
RTECS: GN4550000
IDLH: 100 mg/m3
Exposure limits: NIOSH REL: TWA 0.1 mg/m3 OSHA PEL: TWA 0.1 mg/m3
Measurement methods: NIOSH 5002
Physical description: Colorless, odorless, crystalline powder. [rodenticide]
Incompatibilities and reactivities: Strong oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Hema, back pain; hematoma arms, legs; epis, bleeding lips, muc memb hemorr; abdom pain, vomit, fecal blood; petechial rash; abnor hematologic indices TO: Blood, CVS
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','1c29696fa80d6be0b9dde0fd9b590b4405541aca0360817e3be07a2a67760f40',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0666-welding-fumes','Welding fumes','September 2007, third printing','Publication 2005-149, PDF page 364',NULL,NULL,'Welding fumes',NULL,'NIOSH 7300, 7301, 7303','Synonyms vary depending upon the specific component of the welding fumes.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 364.
RTECS: ZC2550000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca See Appendix A OSHA PEL†: none
Measurement methods: NIOSH 7300, 7301, 7303
Physical description: Fumes generated by the process of joining or cutting pieces of metal by heat, pressure, or both.
Incompatibilities and reactivities: Varies
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Symptoms vary depending upon the specific component of the welding fumes; metal fume fever: flu-like symptoms, dysp, cough, musc pain, fever, chills; interstitial pneu; [carc] TO: Eyes, skin, resp sys, CNS [lung cancer]
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6768e04dc3271ebbd6ef1488a870253a0b2aaba16de2b9cfcc381d4f71c4d740',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0667-wood-dust','Wood dust','September 2007, third printing','Publication 2005-149, PDF page 365',NULL,NULL,'Wood dust',NULL,'NIOSH 0500','Hard wood dust, Soft wood dust, Western red cedar dust','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 365.
RTECS: ZC9850000
IDLH: Ca [N.D.]
Exposure limits: NIOSH REL: Ca TWA 1 mg/m3 See Appendix A OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500
Physical description: Dust from various types of wood.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes; epis; derm; resp hypersensitivity; granulomatous pneu; asthma, cough, wheez, sinusitis; prolonged colds; [carc] TO: Eyes, skin, resp sys [nasal cancer]
First aid: Eye: Irr immed Skin: Soap wash Breath: Fresh air','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','db2a44e5eae508f543634ef74905f5cca0c6a410dc5a648a45e770f9cc4b79e8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0668-m-xylene','m-Xylene','September 2007, third printing','Publication 2005-149, PDF page 365',NULL,'108-38-3','m-Xylene',NULL,'NIOSH 1501, 3800 OSHA 1002','1,3-Dimethylbenzene; meta-Xylene; m-Xylol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 365.
Formula: C6H4(CH3)2
RTECS: ZE2275000
IDLH: 900 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (435 mg/m3) ST 150 ppm (655 mg/m3) OSHA PEL†: TWA 100 ppm (435 mg/m3)
Measurement methods: NIOSH 1501, 3800 OSHA 1002
Physical description: Colorless liquid with an aromatic odor.
Incompatibilities and reactivities: Strong oxidizers, strong acids
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; dizz, excitement, drow, inco, staggering gait; corn vacuolization; anor, nau, vomit, abdom pain; derm TO: Eyes, skin, resp sys, CNS, GI tract, blood, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','51ab24ff8c7ef1ab79a9f86af6421666a75b9fbee82b93eabb62d3d986f69fd8',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0669-o-xylene','o-Xylene','September 2007, third printing','Publication 2005-149, PDF page 366',NULL,'95-47-6','o-Xylene',NULL,'NIOSH 1501, 3800 OSHA 1002','1,2-Dimethylbenzene; ortho-Xylene; o-Xylol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 366.
Formula: C6H4(CH3)2
RTECS: ZE2450000
IDLH: 900 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (435 mg/m3) ST 150 ppm (655 mg/m3) OSHA PEL†: TWA 100 ppm (435 mg/m3)
Measurement methods: NIOSH 1501, 3800 OSHA 1002
Physical description: Colorless liquid with an aromatic odor.
Incompatibilities and reactivities: Strong oxidizers, strong acids
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; dizz, excitement, drow, inco, staggering gait; corn vacuolization; anor, nau, vomit, abdom pain; derm TO: Eyes, skin, resp sys, CNS, GI tract, blood, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','6d4bc494e4c92e290e3e75ca2ea60f48a95e8d55e7497253011176f4d0c96e52',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0670-p-xylene','p-Xylene','September 2007, third printing','Publication 2005-149, PDF page 366',NULL,'106-42-3','p-Xylene',NULL,'NIOSH 1501, 3800 OSHA 1002','1,4-Dimethylbenzene; para-Xylene; p-Xylol','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 366.
Formula: C6H4(CH3)2
RTECS: ZE2625000
IDLH: 900 ppm
Exposure limits: NIOSH REL: TWA 100 ppm (435 mg/m3) ST 150 ppm (655 mg/m3) OSHA PEL†: TWA 100 ppm (435 mg/m3)
Measurement methods: NIOSH 1501, 3800 OSHA 1002
Physical description: Colorless liquid with an aromatic odor. [Note: A solid below 56°F.]
Incompatibilities and reactivities: Strong oxidizers, strong acids
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Irrit eyes, skin, nose, throat; dizz, excitement, drow, inco, staggering gait; corn vacuolization; anor, nau, vomit, abdom pain; derm TO: Eyes, skin, resp sys, CNS, GI tract, blood, liver, kidneys
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','4e43c49e66ffbd07a6489d19f62f9933e0a67a29dfc2c775e655c62d6ec52a2b',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0671-m-xylene-diamine','m-Xylene α,α''-diamine','September 2007, third printing','Publication 2005-149, PDF page 367',NULL,'1477-55-0','m-Xylene α,α''-diamine',NULL,'OSHA 105','1,3-bis(Aminomethyl)benzene; 1,3-Benzenedimethanamine; MXDA; m-Phenylenebis(methylamine); m-Xylylenediamine','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 367.
Formula: C6H4(CH2NH2)2
RTECS: PF8970000
IDLH: N.D.
Exposure limits: NIOSH REL: C 0.1 mg/m3 [skin] OSHA PEL†: none
Measurement methods: OSHA 105
Physical description: Colorless liquid.
Incompatibilities and reactivities: None reported
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: In animals: irrit eyes, skin; liver, kidney, lung damage TO: Eyes, skin, resp sys, liver, kidneys
First aid: Eye: Irr immed Skin: Water flush immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','82a14e6e65b04fffef13731a40d53a531797794f6b7594b8fcaf1c325a831a7f',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0672-xylidine','Xylidine','September 2007, third printing','Publication 2005-149, PDF page 367',NULL,'1300-73-8','Xylidine',NULL,'NIOSH 2002','Aminodimethylbenzene, Aminoxylene, Dimethylaminobenzene, Dimethylaniline, Xylidine isomers (e.g., 2,4-Dimethylaniline) [Note: Dimethylaniline is also used as a synonym for N,N-Dimethylaniline.]','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 367.
Formula: (CH3)2C6H3NH2
RTECS: ZE8575000
IDLH: 50 ppm
Exposure limits: NIOSH REL: TWA 2 ppm (10 mg/m3) [skin] OSHA PEL†: TWA 5 ppm (25 mg/m3) [skin]
Measurement methods: NIOSH 2002
Physical description: Pale-yellow to brown liquid with a weak, aromatic, amine-like odor.
Incompatibilities and reactivities: Strong oxidizers, hypochlorite salts
Exposure routes, symptoms, and target organs: ER: Inh, Abs, Ing, Con SY: Anoxia, cyan, methemo; lung, liver, kidney damage TO: Resp sys, blood, liver, kidneys, CVS
First aid: Eye: Irr immed Skin: Soap wash immed Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','9771d8e44a8ac62e4e91e77b45b97e4e1425b38ae957a5a5b25a8c013f9f5c25',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0673-yttrium','Yttrium','September 2007, third printing','Publication 2005-149, PDF page 368',NULL,'7440-65-5','Yttrium',NULL,'NIOSH 7300, 7301, 7303, 9102 OSHA ID121','Yttrium metal','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 368.
Formula: Y
RTECS: ZG2980000
IDLH: 500 mg/m3 (as Y)
Exposure limits: NIOSH REL*: TWA 1 mg/m3 OSHA PEL*: TWA 1 mg/m3 [*Note: The REL and PEL also apply to other yttrium compounds (as Y).]
Measurement methods: NIOSH 7300, 7301, 7303, 9102 OSHA ID121
Physical description: Dark-gray to black, odorless solid.
Incompatibilities and reactivities: Oxidizers
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes; in animals: pulm irrit; eye inj; possible liver damage TO: Eyes, resp sys, liver
First aid: Eye: Irr immed Skin: Soap wash prompt Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','625b2e0cf204232917cb70907a272ecf96fbe3ee40d8849727f6555aac358c2d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0674-zinc-chloride-fume','Zinc chloride fume','September 2007, third printing','Publication 2005-149, PDF page 368',NULL,'7646-85-7','Zinc chloride fume',NULL,'OSHA ID121','Zinc dichloride fume','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 368.
Formula: ZnCl2
RTECS: ZH1400000
IDLH: 50 mg/m3
Exposure limits: NIOSH REL: TWA 1 mg/m3 ST 2 mg/m3 OSHA PEL†: TWA 1 mg/m3
Measurement methods: OSHA ID121
Physical description: White particulate dispersed in air.
Incompatibilities and reactivities: Potassium
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Irrit eyes, skin, nose, throat; conj; cough, copious sputum; dysp, chest pain, pulm edema, pneu; pulm fib, cor pulmonale; fever; cyan; tachypnea; skin burns TO: Eyes, skin, resp sys, CVS
First aid: Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','3a0bef52240a737c56b193f571832aa785576da5559c93e7653b697edb8c3b2d',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0675-zinc-oxide','Zinc oxide','September 2007, third printing','Publication 2005-149, PDF page 369',NULL,'1314-13-2','Zinc oxide',NULL,'NIOSH 7303, 7502 OSHA ID121, ID143','Zinc peroxide','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 369.
Formula: ZnO
RTECS: ZH4810000
IDLH: 500 mg/m3
Exposure limits: NIOSH REL: Dust: TWA 5 mg/m3 C 15 mg/m3 Fume: TWA 5 mg/m3 ST 10 mg/m3 OSHA PEL†: TWA 5 mg/m3 (fume) TWA 15 mg/m3 (total dust) TWA 5 mg/m3 (resp dust)
Measurement methods: NIOSH 7303, 7502 OSHA ID121, ID143
Physical description: White, odorless solid.
Incompatibilities and reactivities: Chlorinated rubber (at 419°F), water [Note: Slowly decomposed by water.]
Exposure routes, symptoms, and target organs: ER: Inh SY: Metal fume fever: chills, musc ache, nau, fever, dry throat, cough; lass; metallic taste; head; blurred vision; low back pain; vomit; mal; chest tight; dysp, rales, decr pulm func TO: Resp sys
First aid: Breath: Resp support','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','7494ccd3745be65b136cc91abd1dd1596f4df201abb4ecb787e13036d3723303',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0676-zinc-stearate','Zinc stearate','September 2007, third printing','Publication 2005-149, PDF page 369',NULL,'557-05-1','Zinc stearate',NULL,'NIOSH 0500, 0600','Dibasic zinc stearate, Zinc salt of stearic acid, Zinc distearate','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 369.
Formula: Zn(C18H35O2)2
RTECS: ZH5200000
IDLH: N.D.
Exposure limits: NIOSH REL: TWA 10 mg/m3 (total) OSHA PEL†: TWA 15 mg/m3 (total) TWA 5 mg/m3 (resp) TWA 5 mg/m3 (resp)
Measurement methods: NIOSH 0500, 0600
Physical description: Soft, white powder with a slight, characteristic odor.
Incompatibilities and reactivities: Oxidizers, dilute acids [Note: Hydrophobic (i.e., repels water).]
Exposure routes, symptoms, and target organs: ER: Inh, Ing, Con SY: Irrit eyes, skin, upper resp sys; cough TO: Eyes, skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Fresh air Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','dfba32c180efecde208bd556c85bb1251b39a3b54f011e47150718e12a8a4dd1',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW()),
(@niosh_npg_catalog_id,'npg-pdf-2005-149-0677-zirconium-compounds-as-zr','Zirconium compounds (as Zr)','September 2007, third printing','Publication 2005-149, PDF page 370',NULL,'7440-67-7','Zirconium compounds (as Zr)',NULL,'NIOSH 7300, 7301, 9102 OSHA ID121','Zirconium metal: Zirconium Synonyms of other zirconium compounds vary depending upon the specific compound.','Source: NIOSH Pocket Guide to Chemical Hazards, Publication 2005-149, PDF page 370.
Formula: Zr (metal)
RTECS: ZH7070000
IDLH: 50 mg/m3 (as Zr)
Exposure limits: NIOSH REL*: TWA 5 mg/m3 ST 10 mg/m3 [*Note: The REL applies to all zirconium compounds (as Zr) except Zirconium tetrachloride.] OSHA PEL†: TWA 5 mg/m3
Measurement methods: NIOSH 7300, 7301, 9102 OSHA ID121
Physical description: Metal: Soft, malleable, ductile, solid or gray to gold, amorphous powder.
Incompatibilities and reactivities: Potassium nitrate, oxidizers [Note: Fine powder may be stored completely immersed in water.]
Exposure routes, symptoms, and target organs: ER: Inh, Con SY: Skin, lung granulomas; in animals: irrit skin, muc memb; X-ray evidence of retention in lungs TO: Skin, resp sys
First aid: Eye: Irr immed Skin: Soap wash Breath: Resp support Swallow: Medical attention immed','https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','2007-09-01',NOW(),'https://www.cdc.gov/niosh/docs/2005-149/pdfs/2005-149.pdf','ccc0cb71c266be08a54e83a7470f5999b2a2ca414910b4bbae1742aa95f302dc',@niosh_npg_import_user_id,'verification_needed',1,@niosh_npg_import_user_id,@niosh_npg_import_user_id,NOW(),NOW())
ON DUPLICATE KEY UPDATE
 title=VALUES(title),
 edition=VALUES(edition),
 revision_label=VALUES(revision_label),
 cas_number=VALUES(cas_number),
 analytes=VALUES(analytes),
 technique=VALUES(technique),
 keywords=VALUES(keywords),
 summary=VALUES(summary),
 official_url=VALUES(official_url),
 published_on=VALUES(published_on),
 source_retrieved_at=VALUES(source_retrieved_at),
 source_index_url=VALUES(source_index_url),
 import_hash=VALUES(import_hash),
 imported_by=VALUES(imported_by),
 updated_by=VALUES(updated_by),
 updated_at=NOW();
