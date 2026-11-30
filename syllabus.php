<?php
require_once 'includes/config.php';
$page_title = 'Syllabus';

$semesters = [];
$res = mysqli_query($conn, "SELECT * FROM syllabus ORDER BY semester ASC, sort_order ASC");
while ($row = mysqli_fetch_assoc($res)) {
    $semesters[$row['semester']][] = $row;
}

$type_colors = [
    'Theory'    => ['bg' => '#e8f0fe', 'color' => '#1a3a6b',  'border' => '#1a3a6b'],
    'Practical' => ['bg' => '#e8f5e9', 'color' => '#2e7d32',  'border' => '#2e7d32'],
    'Elective'  => ['bg' => '#fff3e0', 'color' => '#e07b20',  'border' => '#e07b20'],
    'Project'   => ['bg' => '#fce4ec', 'color' => '#c2185b',  'border' => '#c2185b'],
];

$official_totals = [1 => 27, 2 => 26, 3 => 26, 4 => 26];
$sem_labels = [
    1 => 'First Year — Semester I',
    2 => 'First Year — Semester II',
    3 => 'Second Year — Semester III',
    4 => 'Second Year — Semester IV'
];

require_once 'includes/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h2><i class="fas fa-book-open"></i> MCA Syllabus</h2>
        <p>Two-Year MCA Programme — Choice Based Credit System (CBCS) — Sant Gadge Baba Amravati University</p>
        <div class="breadcrumb"><a href="index.php">Home</a> <span>&rsaquo;</span> Syllabus</div>
    </div>
</div>

<!-- Official Info Strip -->
<div style="background:var(--primary);color:white;padding:12px 0;border-bottom:3px solid var(--accent);">
    <div class="container">
        <div style="display:flex;flex-wrap:wrap;gap:20px;justify-content:center;font-size:13px;align-items:center;">
            <span><i class="fas fa-university" style="color:var(--accent-light);margin-right:5px;"></i> Sant Gadge Baba Amravati University</span>
            <span><i class="fas fa-file-alt" style="color:var(--accent-light);margin-right:5px;"></i> Direction No. 21/2021 &amp; Notifications No. 37/2021, 139/2021</span>
            <span><i class="fas fa-calendar" style="color:var(--accent-light);margin-right:5px;"></i> Session 2020-21 Onwards</span>
            <span><i class="fas fa-check-circle" style="color:var(--accent-light);margin-right:5px;"></i> AICTE Approved — 2 Year Full-Time MCA</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">

    <?php if (empty($semesters)): ?>
        <div style="text-align:center;padding:60px 20px;color:var(--text-light);">
            <i class="fas fa-book" style="font-size:48px;display:block;margin-bottom:14px;opacity:0.35;"></i>
            <p style="font-size:16px;">Syllabus has not been loaded. Please import the database.sql file or run syllabus_patch.sql in phpMyAdmin.</p>
        </div>
    <?php else: ?>

        <!-- Grading Scheme -->
        <div style="background:var(--bg-white);border:1px solid var(--border);border-radius:var(--radius);padding:20px 24px;margin-bottom:26px;box-shadow:var(--shadow-sm);">
            <h4 style="font-family:var(--font-heading);font-size:16px;color:var(--primary);margin-bottom:14px;">
                <i class="fas fa-star" style="color:var(--accent);margin-right:8px;"></i> Grading Scheme (Table II — Direction No. 21/2021)
            </h4>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div>
                    <p style="font-size:12px;font-weight:700;color:var(--text-mid);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">Theory Grades</p>
                    <div style="display:flex;flex-wrap:wrap;gap:5px;font-size:11px;">
                        <?php foreach ([['AA','80–100','10'],['AB','70–80','9'],['BB','60–70','8'],['BC','55–60','7'],['CC','50–55','6'],['CD','45–50','5'],['DD','40–45','4'],['FF','0–40','Fail']] as $g): ?>
                        <span style="background:var(--bg-light);border:1px solid var(--border);border-radius:5px;padding:3px 8px;white-space:nowrap;">
                            <strong style="color:var(--primary);"><?php echo $g[0]; ?></strong> &nbsp;<?php echo $g[1]; ?>% &nbsp;<span style="color:var(--accent);font-weight:700;">(<?php echo $g[2]; ?> GP)</span>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div>
                    <p style="font-size:12px;font-weight:700;color:var(--text-mid);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">Practical Grades</p>
                    <div style="display:flex;flex-wrap:wrap;gap:5px;font-size:11px;">
                        <?php foreach ([['AA','85–100','10'],['AB','80–85','9'],['BB','75–80','8'],['BC','70–75','7'],['CC','65–70','6'],['CD','60–65','5'],['DD','50–60','4'],['FF','0–50','Fail']] as $g): ?>
                        <span style="background:var(--bg-light);border:1px solid var(--border);border-radius:5px;padding:3px 8px;white-space:nowrap;">
                            <strong style="color:#2e7d32;"><?php echo $g[0]; ?></strong> &nbsp;<?php echo $g[1]; ?>% &nbsp;<span style="color:var(--accent);font-weight:700;">(<?php echo $g[2]; ?> GP)</span>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <p style="font-size:12px;color:var(--text-light);margin-top:12px;">
                <i class="fas fa-info-circle" style="color:var(--primary-light);"></i>
                CGPA ≥ 6.00 = First Class &nbsp;|&nbsp; Min. Pass: Theory 40/100 &nbsp;|&nbsp; Practical 25/50 &nbsp;|&nbsp; Open Elective 25/50 &nbsp;|&nbsp;
                SGPA = Σ(Credit × Grade Points) / Σ Credits
            </p>
        </div>

        <!-- Semester Tabs -->
        <div style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:24px;">
            <?php foreach (array_keys($semesters) as $sem): ?>
            <button onclick="showSem(<?php echo $sem; ?>)" id="tab-<?php echo $sem; ?>"
                    class="sem-tab <?php echo $sem === array_key_first($semesters) ? 'active' : ''; ?>">
                <i class="fas fa-layer-group"></i>&nbsp;
                <?php echo $sem <= 2 ? 'FY' : 'SY'; ?> — Semester <?php echo $sem; ?>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- Panels -->
        <?php foreach ($semesters as $sem => $subjects): ?>
        <div class="sem-panel" id="sem-<?php echo $sem; ?>"
             style="display:<?php echo $sem === array_key_first($semesters) ? 'block' : 'none'; ?>;">

            <!-- Sem banner -->
            <div style="background:linear-gradient(135deg,var(--primary),var(--primary-light));color:white;border-radius:var(--radius);padding:18px 24px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
                <div>
                    <h3 style="font-family:var(--font-heading);font-size:20px;margin-bottom:4px;"><?php echo $sem_labels[$sem] ?? "Semester $sem"; ?></h3>
                    <p style="font-size:13px;opacity:0.85;">SGB Amravati University &nbsp;&bull;&nbsp; Two Year MCA (CBCS) &nbsp;&bull;&nbsp; Session 2020-21 onwards</p>
                </div>
                <div style="text-align:center;background:rgba(255,255,255,0.15);border-radius:10px;padding:12px 24px;">
                    <div style="font-size:32px;font-weight:700;line-height:1;"><?php echo $official_totals[$sem]; ?></div>
                    <div style="font-size:12px;opacity:0.85;margin-top:2px;">Total Credits</div>
                </div>
            </div>

            <!-- Type badges -->
            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px;">
            <?php
            $type_counts = array_count_values(array_column($subjects,'subject_type'));
            foreach ($type_counts as $type => $count):
                $tc = $type_colors[$type] ?? ['bg'=>'#eee','color'=>'#333'];
            ?>
                <span style="background:<?php echo $tc['bg']; ?>;color:<?php echo $tc['color']; ?>;padding:5px 14px;border-radius:20px;font-size:12px;font-weight:700;border:1px solid <?php echo $tc['color']; ?>44;">
                    <?php echo $type; ?>: <?php echo $count; ?>
                </span>
            <?php endforeach; ?>
            </div>

            <!-- Subject Cards -->
            <div class="syllabus-grid" style="margin-bottom:26px;">
            <?php foreach ($subjects as $s):
                $tc = $type_colors[$s['subject_type']] ?? ['bg'=>'#eee','color'=>'#333','border'=>'#333'];
            ?>
                <div class="syllabus-card" style="border-left:4px solid <?php echo $tc['border']; ?>;">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
                        <div style="flex:1;">
                            <?php if ($s['subject_code']): ?>
                            <span style="font-size:11px;font-weight:700;color:var(--text-light);letter-spacing:0.5px;background:var(--bg-light);border:1px solid var(--border);border-radius:4px;padding:2px 7px;display:inline-block;margin-bottom:5px;"><?php echo htmlspecialchars($s['subject_code']); ?></span>
                            <?php endif; ?>
                            <h4 style="font-size:14px;color:var(--primary);line-height:1.35;"><?php echo htmlspecialchars($s['subject_name']); ?></h4>
                        </div>
                        <div style="display:flex;flex-direction:column;align-items:flex-end;gap:5px;flex-shrink:0;">
                            <span class="subj-type-badge" style="background:<?php echo $tc['bg']; ?>;color:<?php echo $tc['color']; ?>;"><?php echo $s['subject_type']; ?></span>
                            <?php if ($s['credits']): ?>
                            <span style="font-size:12px;color:var(--text-light);font-weight:600;">
                                <i class="fas fa-star" style="color:var(--accent);font-size:10px;"></i> <?php echo $s['credits']; ?> Cr
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if ($s['description']): ?>
                    <p class="syllabus-desc"><?php echo htmlspecialchars($s['description']); ?></p>
                    <?php endif; ?>
                    <?php if ($s['pdf_file']): ?>
                    <div style="margin-top:12px;">
                        <a href="uploads/syllabus/<?php echo htmlspecialchars($s['pdf_file']); ?>" target="_blank"
                           class="btn btn-primary" style="padding:7px 14px;font-size:12px;">
                            <i class="fas fa-file-pdf"></i> Download PDF
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            </div>

            <!-- Examination Scheme Table -->
            <div style="background:var(--bg-white);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow-sm);margin-bottom:26px;">
                <div style="background:var(--primary);color:white;padding:14px 20px;">
                    <h4 style="font-family:var(--font-heading);font-size:15px;margin:0;">
                        <i class="fas fa-table"></i>&nbsp; Examination Scheme — Semester <?php echo $sem; ?>
                    </h4>
                </div>
                <div style="overflow-x:auto;">
                <table class="data-table" style="font-size:13px;min-width:620px;">
                    <thead>
                        <tr>
                            <th style="width:36px;">Sr.</th>
                            <th>Code</th>
                            <th>Subject</th>
                            <th style="text-align:center;">Category</th>
                            <th style="text-align:center;">Credits</th>
                            <th style="text-align:center;">Theory Marks<br><small style="font-weight:400;">Ext(80)+Sess(20)</small></th>
                            <th style="text-align:center;">Practical Marks<br><small style="font-weight:400;">Ext(25)+Sess(25)</small></th>
                            <th style="text-align:center;">Total</th>
                            <th style="text-align:center;">Min Pass</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $sr = 1; foreach ($subjects as $s):
                        $tc   = $type_colors[$s['subject_type']] ?? ['bg'=>'#eee','color'=>'#333'];
                        $code = $s['subject_code'] ?? '';
                        // Open Elective codes
                        $is_oe = in_array($code, ['MCA20106','MCA20206','MCA20306']);
                    ?>
                    <tr>
                        <td style="text-align:center;"><?php echo $sr++; ?></td>
                        <td style="font-weight:700;color:var(--text-light);font-size:11px;white-space:nowrap;"><?php echo htmlspecialchars($code ?: '—'); ?></td>
                        <td style="font-weight:600;"><?php echo htmlspecialchars($s['subject_name']); ?></td>
                        <td style="text-align:center;">
                            <span style="background:<?php echo $tc['bg']; ?>;color:<?php echo $tc['color']; ?>;padding:2px 8px;border-radius:10px;font-size:11px;font-weight:700;">
                                <?php echo $s['subject_type']; ?>
                            </span>
                        </td>
                        <td style="text-align:center;font-weight:700;color:var(--primary);"><?php echo $s['credits'] ?: '—'; ?></td>

                        <?php if ($sem == 4): ?>
                            <?php if ($code === 'MCA20401'): ?>
                            <td colspan="2" style="text-align:center;color:var(--primary-light);font-weight:600;">Ext 200 + Sess 50</td>
                            <td style="text-align:center;font-weight:700;background:var(--bg-light);">250</td>
                            <td style="text-align:center;color:#c62828;">125</td>
                            <?php elseif ($code === 'MCA20402'): ?>
                            <td colspan="2" style="text-align:center;color:#2e7d32;font-weight:600;">External 50</td>
                            <td style="text-align:center;font-weight:700;background:var(--bg-light);">50</td>
                            <td style="text-align:center;color:#c62828;">25</td>
                            <?php else: ?>
                            <td colspan="2" style="text-align:center;color:var(--accent);font-weight:600;">50 (Internal/Online)</td>
                            <td style="text-align:center;font-weight:700;background:var(--bg-light);">50</td>
                            <td style="text-align:center;color:#c62828;">25</td>
                            <?php endif; ?>

                        <?php elseif ($is_oe): ?>
                            <td colspan="2" style="text-align:center;color:var(--accent);font-weight:600;">50 (Internal Assessment)</td>
                            <td style="text-align:center;font-weight:700;background:var(--bg-light);">50</td>
                            <td style="text-align:center;color:#c62828;">25</td>

                        <?php elseif ($s['subject_type'] === 'Theory'): ?>
                            <td style="text-align:center;color:var(--primary-light);font-weight:600;">80 + 20 = 100</td>
                            <td style="text-align:center;color:var(--text-light);">—</td>
                            <td style="text-align:center;font-weight:700;background:var(--bg-light);">100</td>
                            <td style="text-align:center;color:#c62828;">40</td>

                        <?php elseif ($s['subject_type'] === 'Practical' || $s['subject_type'] === 'Project'): ?>
                            <td style="text-align:center;color:var(--text-light);">—</td>
                            <td style="text-align:center;color:#2e7d32;font-weight:600;">25 + 25 = 50</td>
                            <td style="text-align:center;font-weight:700;background:var(--bg-light);">50</td>
                            <td style="text-align:center;color:#c62828;">25</td>

                        <?php else: /* Elective Theory */ ?>
                            <td style="text-align:center;color:var(--primary-light);font-weight:600;">80 + 20 = 100</td>
                            <td style="text-align:center;color:#2e7d32;font-weight:600;">25 + 25 = 50</td>
                            <td style="text-align:center;font-weight:700;background:var(--bg-light);">150</td>
                            <td style="text-align:center;color:#c62828;">40 / 25</td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr style="background:var(--primary);color:white;">
                            <td colspan="4" style="padding:11px 14px;font-weight:700;font-family:var(--font-heading);">
                                Total — <?php echo $sem_labels[$sem]; ?>
                            </td>
                            <td style="text-align:center;font-weight:700;font-size:18px;"><?php echo $official_totals[$sem]; ?></td>
                            <td colspan="4" style="text-align:center;font-size:13px;opacity:0.85;padding:11px 14px;">
                                <?php
                                if ($sem == 1 || $sem == 2) echo 'Theory: 500 | Practical: 200 | Open Elective: 50 | Grand Total: 750';
                                elseif ($sem == 3) echo 'Theory: 400 | Practical: 200 | Open Elective: 50 | Grand Total: 750 (approx)';
                                else echo 'Industry Project: 250 | Seminar: 50 | Online Subject: 50 | Grand Total: 350';
                                ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
                </div>
            </div>

            <!-- Elective Details by Semester -->
            <?php if ($sem == 2): ?>
            <div style="background:var(--bg-white);border:1px solid var(--border);border-radius:var(--radius);padding:20px 24px;box-shadow:var(--shadow-sm);margin-bottom:24px;">
                <h4 style="font-family:var(--font-heading);font-size:16px;color:var(--primary);margin-bottom:14px;">
                    <i class="fas fa-code-branch" style="color:var(--accent);margin-right:8px;"></i>
                    Elective 1 Options — MCA20205 (choose any one)
                </h4>
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:12px;">
                    <?php foreach ([
                        ['i)','Computer Graphics','Video display devices, output primitives (DDA, Bresenham), 2D/3D transformations, viewing & clipping, bezier curves, visible surface detection, illumination models.'],
                        ['ii)','Data Security','Program security, malicious code, OS & database security, authentication, network firewalls, IDS, encryption protocols (PEM, SSL, IPSec), legal & ethical issues.'],
                        ['iii)','Optimization Techniques','Dynamic programming, LP (Graphical, Simplex, Big-M, Two-phase, Duality), transportation & assignment problems, game theory, CPM, PERT.'],
                    ] as $opt): ?>
                    <div style="background:var(--bg-light);border:1px solid var(--border);border-radius:8px;padding:14px;">
                        <p style="font-size:12px;font-weight:700;color:var(--accent);margin-bottom:4px;"><?php echo $opt[0]; ?></p>
                        <h5 style="font-size:14px;color:var(--primary);margin-bottom:6px;"><?php echo $opt[1]; ?></h5>
                        <p style="font-size:12px;color:var(--text-mid);line-height:1.5;"><?php echo $opt[2]; ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($sem == 3): ?>
            <div style="background:var(--bg-white);border:1px solid var(--border);border-radius:var(--radius);padding:20px 24px;box-shadow:var(--shadow-sm);margin-bottom:24px;">
                <h4 style="font-family:var(--font-heading);font-size:16px;color:var(--primary);margin-bottom:14px;">
                    <i class="fas fa-code-branch" style="color:var(--accent);margin-right:8px;"></i>
                    Elective Options — Semester III
                </h4>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                    <div>
                        <p style="font-weight:700;font-size:12px;color:var(--text-mid);margin-bottom:10px;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid var(--accent);padding-bottom:6px;">Elective 2 — MCA20304 (choose one)</p>
                        <?php foreach ([['i)','Animation & Movie Making','Flash animation, motion/path animation, sound, action scripts, video capture, editing, publishing to DVD/web/DV tape.'],['ii)','Cyber Security & Digital Forensic','Cyber threats, malware, botnets, attack classification, critical infrastructure protection, digital forensics, evidence collection & investigation tools.'],['iii)','Block Chain Technology','Distributed consensus, hash functions, digital signatures (ECDSA), Bitcoin protocol, Ethereum, smart contracts in Solidity, cryptocurrency regulation, IoT & medical record applications.']] as $opt): ?>
                        <div style="background:var(--bg-light);border:1px solid var(--border);border-radius:8px;padding:12px;margin-bottom:8px;">
                            <span style="font-size:11px;font-weight:700;color:var(--accent);"><?php echo $opt[0]; ?></span>
                            <strong style="font-size:13px;color:var(--primary);display:block;margin:3px 0;"><?php echo $opt[1]; ?></strong>
                            <p style="font-size:12px;color:var(--text-mid);line-height:1.5;margin:0;"><?php echo $opt[2]; ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div>
                        <p style="font-weight:700;font-size:12px;color:var(--text-mid);margin-bottom:10px;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid var(--accent);padding-bottom:6px;">Elective 3 — MCA20305 (choose one)</p>
                        <?php foreach ([['i)','Software Testing','Testing fundamentals, SDLC levels (unit, integration, system, acceptance), black-box (equivalence partitioning, BVA, cause-effect), white-box (statement/branch/path coverage), test management, testing tools, OO testing.'],['ii)','Mobile Application Development','J2ME/MIDlet programming, Android architecture, Eclipse/ADT setup, activity lifecycle, UI widgets, SQLite database, publishing Android apps.'],['iii)','Internet of Things (IoT)','IoT architecture & reference model, enabling technologies (WSN, cloud, Hadoop), Arduino & Raspberry Pi programming, sensors, data management, home automation, smart cities, agriculture, retail.'],['iv)','Soft Computing','Fuzzy sets & logic, fuzzy inference systems, neural network models (feed-forward, RBF, ART), genetic algorithms, ANFIS, MATLAB/Python toolboxes for ANN & fuzzy logic.']] as $opt): ?>
                        <div style="background:var(--bg-light);border:1px solid var(--border);border-radius:8px;padding:12px;margin-bottom:8px;">
                            <span style="font-size:11px;font-weight:700;color:var(--accent);"><?php echo $opt[0]; ?></span>
                            <strong style="font-size:13px;color:var(--primary);display:block;margin:3px 0;"><?php echo $opt[1]; ?></strong>
                            <p style="font-size:12px;color:var(--text-mid);line-height:1.5;margin:0;"><?php echo $opt[2]; ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if ($sem == 4): ?>
            <div style="background:var(--bg-white);border:1px solid var(--border);border-radius:var(--radius);padding:20px 24px;box-shadow:var(--shadow-sm);margin-bottom:24px;">
                <h4 style="font-family:var(--font-heading);font-size:16px;color:var(--primary);margin-bottom:14px;">
                    <i class="fas fa-laptop" style="color:var(--accent);margin-right:8px;"></i>
                    Online Subject Options — MCA20403 (choose one, conducted in online mode)
                </h4>
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:12px;">
                    <?php foreach ([
                        ['i)','Management Information System','Information systems types, strategic planning models, management control models, functional subsystems (marketing, finance, HR, logistics), DSS, expert systems.'],
                        ['ii)','Entrepreneurship Development','Entrepreneurial competence, business environment, pre-feasibility, ownership & capital budgeting, launching small business, managing & financing the enterprise, venture capital.'],
                        ['iii)','Enterprise Resource Planning (ERP)','ERP evolution & structure, BPR, data warehousing, supply chain management, ERP functional modules, implementation lifecycle, e-commerce integration, SAP/Oracle case studies.'],
                        ['iv)','Research Methodology','Research process, hypothesis testing, research design, experimental design, data interpretation, paper writing, journal selection, LaTeX/MS Office, plagiarism tools (Zotero, Mendeley).'],
                    ] as $opt): ?>
                    <div style="background:var(--bg-light);border:1px solid var(--border);border-radius:8px;padding:14px;">
                        <span style="font-size:11px;font-weight:700;color:var(--accent);"><?php echo $opt[0]; ?></span>
                        <strong style="font-size:13px;color:var(--primary);display:block;margin:4px 0;"><?php echo $opt[1]; ?></strong>
                        <p style="font-size:12px;color:var(--text-mid);line-height:1.5;margin:0;"><?php echo $opt[2]; ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

        </div><!-- end sem-panel -->
        <?php endforeach; ?>

    <?php endif; ?>
    </div>
</section>

<style>
.sem-tab {
    padding: 10px 18px;
    background: var(--bg-white);
    border: 2px solid var(--border);
    border-radius: 8px;
    font-size: 14px;
    font-weight: 700;
    color: var(--text-mid);
    cursor: pointer;
    font-family: var(--font-body);
    transition: all 0.2s;
    white-space: nowrap;
}
.sem-tab:hover { border-color: var(--primary-light); color: var(--primary); }
.sem-tab.active { background: var(--primary); color: white; border-color: var(--primary); }
.syllabus-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 14px;
}
.syllabus-card {
    background: var(--bg-white);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 16px;
    box-shadow: var(--shadow-sm);
    transition: transform 0.2s, box-shadow 0.2s;
}
.syllabus-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }
.subj-type-badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}
.syllabus-desc {
    font-size: 12px;
    color: var(--text-mid);
    line-height: 1.6;
    margin-top: 10px;
    border-top: 1px solid var(--border);
    padding-top: 10px;
}
@media (max-width: 700px) {
    .syllabus-grid { grid-template-columns: 1fr; }
}
</style>

<script>
function showSem(n) {
    document.querySelectorAll('.sem-panel').forEach(p => p.style.display = 'none');
    document.querySelectorAll('.sem-tab').forEach(t => t.classList.remove('active'));
    document.getElementById('sem-' + n).style.display = 'block';
    document.getElementById('tab-' + n).classList.add('active');
}
</script>

<?php require_once 'includes/footer.php'; ?>
