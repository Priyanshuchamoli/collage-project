<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
include 'includes/header.php';
?>

<div class="container-fluid my-4 px-4">
    <h3 class="fw-bold mb-4"><i class="fa-solid fa-code me-2"></i>Code Practice</h3>
    
    <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill px-4" id="pills-web-tab" data-bs-toggle="pill" data-bs-target="#pills-web" type="button" role="tab" aria-selected="true">Web (HTML/CSS/JS)</button>
        </li>
        <!-- <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill px-4 ms-2" id="pills-compiler-tab" data-bs-toggle="pill" data-bs-target="#pills-compiler" type="button" role="tab" aria-selected="false">Compiler (Python)</button>
        </li> -->
    </ul>

    <div class="tab-content" id="pills-tabContent">
        <!-- Web Editor Tab -->
        <div class="tab-pane fade show active" id="pills-web" role="tabpanel">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                            <span>Web Editor</span>
                            <button id="run-web" class="btn btn-sm btn-success"><i class="fa-solid fa-play me-1"></i>Run</button>
                        </div>
                        <div class="card-body p-0">
                            <div id="web-editor" style="height: 500px; width: 100%;"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-light">Live Preview</div>
                        <div class="card-body p-0">
                            <iframe id="web-preview" style="width: 100%; height: 500px; border: none; background: #fff;"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Compiler Tab -->
        <div class="tab-pane fade" id="pills-compiler" role="tabpanel">
            <div class="row">
                <div class="col-md-8 mb-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                            <select id="language-select" class="form-select form-select-sm w-auto d-inline-block">
                                <option value="71">Python (3.8.1)</option>
                                <option value="50">C (GCC 9.2.0)</option>
                                <option value="54">C++ (GCC 9.2.0)</option>
                            </select>
                            <button id="run-code" class="btn btn-sm btn-success"><i class="fa-solid fa-play me-1"></i>Run Code</button>
                        </div>
                        <div class="card-body p-0">
                            <div id="compiler-editor" style="height: 500px; width: 100%;"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-light">Output Console</div>
                        <div class="card-body bg-dark text-light font-monospace p-3 overflow-auto" id="output-console" style="height: 500px;">
                            // Output will appear here
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Monaco Editor Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.38.0/min/vs/loader.min.js"></script>
<script>
    require.config({ paths: { 'vs': 'https://cdnjs.cloudflare.com/ajax/libs/monaco-editor/0.38.0/min/vs' }});
    require(['vs/editor/editor.main'], function() {
        // Web Editor (HTML default)
        const webEditor = monaco.editor.create(document.getElementById('web-editor'), {
            value: `<!DOCTYPE html>\n<html>\n<head>\n  <style>\n    body { color: blue; }\n  </style>\n</head>\n<body>\n  <h1>Hello World</h1>\n</body>\n</html>`,
            language: 'html',
            theme: 'vs-dark',
            automaticLayout: true
        });

        document.getElementById('run-web').addEventListener('click', () => {
            const code = webEditor.getValue();
            const previewFrame = document.getElementById('web-preview');
            const preview = previewFrame.contentDocument || previewFrame.contentWindow.document;
            preview.open();
            preview.write(code);
            preview.close();
        });

        // Compiler Editor
        let compilerEditor = monaco.editor.create(document.getElementById('compiler-editor'), {
            value: `print("Hello from Python!")`,
            language: 'python',
            theme: 'vs-dark',
            automaticLayout: true
        });

        document.getElementById('language-select').addEventListener('change', (e) => {
            let lang = 'python';
            let val = `print("Hello World!")`;
            if(e.target.value == '50') { lang = 'c'; val = `#include <stdio.h>\nint main() {\n  printf("Hello C!\\n");\n  return 0;\n}`; }
            else if(e.target.value == '54') { lang = 'cpp'; val = `#include <iostream>\nusing namespace std;\nint main() {\n  cout << "Hello C++!" << endl;\n  return 0;\n}`; }
            monaco.editor.setModelLanguage(compilerEditor.getModel(), lang);
            compilerEditor.setValue(val);
        });

        document.getElementById('run-code').addEventListener('click', async () => {
            const code = compilerEditor.getValue();
            const langValue = document.getElementById('language-select').value;
            const output = document.getElementById('output-console');
            output.innerHTML = "Executing...";
            
            let lang = 'python';
            let version = '3.10.0';
            
            if (langValue == '50') {
                lang = 'c';
                version = '10.2.0';
            }
            else if (langValue == '54') {
                lang = 'c++';
                version = '10.2.0';
            }

            try {
                const response = await fetch('https://emkc.org/api/v2/piston/execute', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        language: lang,
                        version: version,
                        files: [{ content: code }]
                    })
                });
                
                const result = await response.json();
                if (result.run) {
                    let outHtml = (result.run.output || "").replace(/\n/g, '<br>');
                    if (result.compile && result.compile.stderr) {
                        outHtml = "<span class='text-danger'>" + result.compile.stderr.replace(/\n/g, '<br>') + "</span><br>" + outHtml;
                    }
                    output.innerHTML = outHtml || "<em>(No output)</em>";
                } else {
                    output.innerHTML = "<span class='text-danger'>" + (result.message || "Execution error.") + "</span>";
                }
            } catch (err) {
                console.error(err);
                output.innerHTML = "<span class='text-danger'>Error connecting to execution engine.</span>";
            }
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
