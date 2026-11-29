import 'package:flutter/material.dart';
import '../api.dart';
import '../main.dart';
import '../widgets/common.dart';

class ObservationsPage extends StatefulWidget {
  const ObservationsPage({super.key, required this.api});
  final ElevenApi api;
  @override
  State<ObservationsPage> createState() => _ObservationsPageState();
}

class _ObservationsPageState extends State<ObservationsPage> {
  List<Map<String, dynamic>> notes = [];
  bool busy = true;
  String? error;
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (mounted) load();
    });
  }

  Future<void> load() async {
    setState(() { busy = true; error = null; });
    try {
      final payload = Map<String, dynamic>.from(await widget.api.request('GET', '/observaciones') as Map);
      if (!mounted) return;
      setState(() => notes = (payload['data'] as List)
          .map((e) => Map<String, dynamic>.from(e as Map)).toList());
    } catch (e) {
      if (mounted) setState(() => error = e.toString());
    } finally {
      if (mounted) setState(() => busy = false);
    }
  }

  String label(String state) => switch (state) {
    'pendiente' => 'Pendiente',
    'en_revision' => 'En revisión',
    'resuelta' => 'Resuelta',
    _ => state,
  };

  Future<void> edit([Map<String, dynamic>? item]) async {
    if (!mounted) return;
    final saved = await showModalBottomSheet<bool>(
      context: context,
      isScrollControlled: true,
      useSafeArea: true,
      showDragHandle: true,
      builder: (_) => _ObservationForm(api: widget.api, item: item),
    );
    if (saved == true && mounted) {
      await load();
    }
  }

  Future<void> remove(Map<String, dynamic> item) async {
    final confirmed = await showDialog<bool>(context: context, builder: (context) => AlertDialog(
      title: const Text('Eliminar observación'),
      content: Text('¿Eliminar "${item['titulo']}"? Esta acción es irreversible.'),
      actions: [
        TextButton(onPressed: () => Navigator.pop(context, false), child: const Text('Cancelar')),
        FilledButton(onPressed: () => Navigator.pop(context, true), child: const Text('Eliminar')),
      ],
    ));
    if (confirmed != true) return;
    try {
      await widget.api.request('DELETE', '/observaciones/${item['id']}');
      await load();
    } catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
    }
  }

  @override
  Widget build(BuildContext context) {
    if (busy) return const Center(child: CircularProgressIndicator());
    if (error != null) return ErrorView(error!, load);
    return RefreshIndicator(onRefresh: load, child: ListView(padding: const EdgeInsets.all(14), children: [
      Card(color: const Color(0xFFF3EDEB), child: Padding(padding: const EdgeInsets.all(16), child: Column(
        crossAxisAlignment: CrossAxisAlignment.start, children: [
          const Text('Observaciones internas', style: TextStyle(fontSize: 19, fontWeight: FontWeight.bold, color: ink)),
          const SizedBox(height: 8),
          const Text('Registra actividades internas. Este módulo demuestra GET, POST, PUT y DELETE con Laravel y MySQL.'),
          const SizedBox(height: 12),
          FilledButton.icon(onPressed: () => edit(), icon: const Icon(Icons.add), label: const Text('Nueva observación')),
        ],
      ))),
      const SectionHeading('Registro de observaciones'),
      if (notes.isEmpty) const Card(child: Padding(padding: EdgeInsets.all(22), child: Text('Todavía no hay observaciones. Crea la primera.'))),
      ...notes.map((item) => Card(child: Padding(padding: const EdgeInsets.all(14), child: Column(
        crossAxisAlignment: CrossAxisAlignment.start, children: [
          Text('${item['titulo']}', style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold)),
          const SizedBox(height: 5),
          Text('${item['descripcion'] ?? 'Sin descripción'}', style: const TextStyle(fontSize: 13)),
          const SizedBox(height: 9),
          Chip(label: Text(label(item['estado'].toString()))),
          Row(mainAxisAlignment: MainAxisAlignment.end, children: [
            TextButton.icon(onPressed: () => edit(item), icon: const Icon(Icons.edit_outlined), label: const Text('Editar')),
            TextButton.icon(onPressed: () => remove(item), icon: const Icon(Icons.delete_outline), label: const Text('Eliminar')),
          ]),
        ],
      )))),
      const SizedBox(height: 24),
    ]));
  }
}

// El formulario es dueño de sus controladores: Flutter los libera únicamente
// cuando la hoja modal terminó de desmontarse (también durante animaciones).
class _ObservationForm extends StatefulWidget {
  const _ObservationForm({required this.api, this.item});

  final ElevenApi api;
  final Map<String, dynamic>? item;

  @override
  State<_ObservationForm> createState() => _ObservationFormState();
}

class _ObservationFormState extends State<_ObservationForm> {
  late final TextEditingController title;
  late final TextEditingController detail;
  late String status;
  bool saving = false;
  String? formError;

  @override
  void initState() {
    super.initState();
    title = TextEditingController(text: widget.item?['titulo']?.toString() ?? '');
    detail = TextEditingController(text: widget.item?['descripcion']?.toString() ?? '');
    status = widget.item?['estado']?.toString() ?? 'pendiente';
  }

  @override
  void dispose() {
    title.dispose();
    detail.dispose();
    super.dispose();
  }

  Future<void> save() async {
    if (saving) return;
    if (title.text.trim().length < 3) {
      setState(() => formError = 'El título debe tener al menos 3 caracteres.');
      return;
    }
    setState(() {
      saving = true;
      formError = null;
    });
    try {
      final body = <String, dynamic>{
        'titulo': title.text.trim(),
        'descripcion': detail.text.trim(),
        'estado': status,
      };
      if (widget.item == null) {
        await widget.api.request('POST', '/observaciones', body: body);
      } else {
        await widget.api.request('PUT', '/observaciones/${widget.item!['id']}', body: body);
      }
      if (!mounted) return;
      Navigator.of(context).pop(true);
    } catch (error) {
      if (!mounted) return;
      setState(() {
        saving = false;
        formError = error.toString();
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: EdgeInsets.fromLTRB(
        20, 0, 20, MediaQuery.of(context).viewInsets.bottom + 24,
      ),
      child: SingleChildScrollView(
        child: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.stretch,
          children: [
            Text(
              widget.item == null ? 'Nueva observación' : 'Editar observación',
              style: const TextStyle(
                fontWeight: FontWeight.w800, fontSize: 20, color: wine,
              ),
            ),
            const SizedBox(height: 16),
            TextField(
              controller: title,
              maxLength: 100,
              decoration: const InputDecoration(
                labelText: 'Título', hintText: 'Ejemplo: revisar formulario',
              ),
            ),
            const SizedBox(height: 10),
            TextField(
              controller: detail,
              maxLines: 3,
              maxLength: 1000,
              decoration: const InputDecoration(labelText: 'Descripción interna'),
            ),
            const SizedBox(height: 10),
            DropdownButtonFormField<String>(
              value: status,
              items: const [
                DropdownMenuItem(value: 'pendiente', child: Text('Pendiente')),
                DropdownMenuItem(value: 'en_revision', child: Text('En revisión')),
                DropdownMenuItem(value: 'resuelta', child: Text('Resuelta')),
              ],
              onChanged: saving ? null : (value) {
                if (value != null) setState(() => status = value);
              },
              decoration: const InputDecoration(labelText: 'Estado'),
            ),
            if (formError != null)
              Padding(
                padding: const EdgeInsets.symmetric(vertical: 8),
                child: Text(formError!, style: const TextStyle(color: Colors.red)),
              ),
            const SizedBox(height: 15),
            FilledButton.icon(
              onPressed: saving ? null : save,
              icon: const Icon(Icons.save_outlined),
              label: Text(saving ? 'Guardando...' : 'Guardar observación'),
            ),
          ],
        ),
      ),
    );
  }
}
