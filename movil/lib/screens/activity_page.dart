import 'package:flutter/material.dart';
import '../api.dart';
import '../main.dart';
import '../widgets/common.dart';

class ActivityPage extends StatefulWidget {
  const ActivityPage({super.key, required this.api});
  final ElevenApi api;
  @override
  State<ActivityPage> createState() => _ActivityPageState();
}

class _ActivityPageState extends State<ActivityPage> {
  List<Map<String, dynamic>> notes = [];
  bool busy = true;
  String? error;
  String filter = 'todas';
  @override
  void initState() { super.initState(); load(); }
  Future<void> load() async {
    setState(() { busy = true; error = null; });
    try {
      final result = Map<String, dynamic>.from(await widget.api.request('GET', '/observaciones') as Map);
      if (mounted) setState(() => notes = (result['data'] as List)
          .map((v) => Map<String, dynamic>.from(v as Map)).toList());
    } catch (e) {
      if (mounted) setState(() => error = e.toString());
    } finally {
      if (mounted) setState(() => busy = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    if (busy) return const Center(child: CircularProgressIndicator());
    if (error != null) return ErrorView(error!, load);
    final shown = notes.where((n) => filter == 'todas' || n['estado'] == filter).toList();
    return RefreshIndicator(onRefresh: load, child: ListView(padding: const EdgeInsets.all(14), children: [
      const SectionHeading('Actividad interna'),
      const Card(child: Padding(padding: EdgeInsets.all(16), child: Text(
        'Los registros de esta pantalla se consultan en la API REST de Laravel y comparten la base de datos MySQL.'))),
      Wrap(spacing: 7, children: [
        ChoiceChip(label: const Text('Todas'), selected: filter == 'todas',
          onSelected: (_) => setState(() => filter = 'todas')),
        ChoiceChip(label: const Text('Pendientes'), selected: filter == 'pendiente',
          onSelected: (_) => setState(() => filter = 'pendiente')),
        ChoiceChip(label: const Text('En revisión'), selected: filter == 'en_revision',
          onSelected: (_) => setState(() => filter = 'en_revision')),
        ChoiceChip(label: const Text('Resueltas'), selected: filter == 'resuelta',
          onSelected: (_) => setState(() => filter = 'resuelta')),
      ]),
      if (shown.isEmpty) const Padding(padding: EdgeInsets.all(20), child: Text('No hay registros para este filtro.')),
      ...shown.map((item) => Card(child: ListTile(
        leading: const CircleAvatar(backgroundColor: Color(0xFFF2E7EA),
          child: Icon(Icons.history, color: wine)),
        title: Text('${item['titulo']}'),
        subtitle: Text('${item['descripcion'] ?? 'Sin descripción'}\nActualizado: ${item['updated_at'] ?? '-'}'),
        isThreeLine: true,
        trailing: Icon(item['estado'] == 'resuelta' ? Icons.check_circle : Icons.pending,
          color: item['estado'] == 'resuelta' ? Colors.green : wine),
      ))),
    ]));
  }
}
