const fs = require('node:fs');
const path = require('node:path');
const assert = require('node:assert/strict');

const moduleHtml = fs.readFileSync(path.join(__dirname, '..', 'modulos', 'organizador_apps.php'), 'utf8');
const controller = fs.readFileSync(path.join(__dirname, '..', 'js', 'organizador_apps.js'), 'utf8');
const inlineScript = moduleHtml.match(/<script>([\s\S]*?)<\/script>/)?.[1];
assert.ok(inlineScript, 'No se encontró la mejora de selección por grupo.');
new Function(inlineScript);
assert.match(inlineScript, /oaBulkSelectedApps = new Set\(\)/);
assert.match(inlineScript, /Mover seleccionadas/);
assert.match(inlineScript, /oaAssignments\[id\] = destination/);
assert.match(inlineScript, /oaExpandedFolder = destination \|\| '__loose'/);
assert.match(inlineScript, /organizador-unfoldered \[data-app-id\]/, 'La sección Sin carpeta debe conservarse abierta cuando se cambia una asignación.');
assert.match(inlineScript, /organizador-unfoldered details/);
assert.match(controller, /oaPost\('apply',\{profile:oaActiveProfile,changes:\{visibility,assignments,deleteFolders\}\}\)/, 'Los movimientos en grupo deben quedar staged y enviarse solo al guardar cambios.');

console.log('ORGANIZER_BULK_ASSIGNMENT_STAYS_STAGED_AND_LOOSE_LIST_EXPANDED_OK');
