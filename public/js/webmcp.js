// Offers the site's read-only MCP tools to agents running in the browser (WebMCP).
// Browsers without WebMCP support skip this file's work entirely.
(function () {
    const modelContext = navigator.modelContext || document.modelContext;
    const source = document.getElementById('webmcp-tools');
    if (!modelContext || typeof modelContext.registerTool !== 'function' || !source) return;

    const { endpoint, tools } = JSON.parse(source.textContent);

    async function callTool(name, args) {
        const response = await fetch(endpoint, {
            method: 'POST',
            credentials: 'omit',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json, text/event-stream' },
            body: JSON.stringify({ jsonrpc: '2.0', id: 1, method: 'tools/call', params: { name, arguments: args || {} } }),
        });
        if (!response.ok) throw new Error('The church website returned an error (' + response.status + ').');

        const message = await response.json();
        if (message.error) throw new Error(message.error.message);
        return message.result;
    }

    tools.forEach((tool) => {
        try {
            const registered = modelContext.registerTool({ ...tool, execute: (args) => callTool(tool.name, args) });
            if (registered && registered.catch) registered.catch((error) => console.warn('WebMCP:', error));
        } catch (error) {
            console.warn('WebMCP:', error);
        }
    });
})();
