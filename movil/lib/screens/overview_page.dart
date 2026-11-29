import 'package:flutter/material.dart';
import '../api.dart';
import '../widgets/common.dart';

class OverviewPage extends StatefulWidget {
  const OverviewPage({super.key, required this.api});
  final ElevenApi api;
  @override
  State<OverviewPage> createState() => _OverviewPageState();
}

class _OverviewPageState extends State<OverviewPage> {
  bool busy = true;
  String? error;
  List<Map<String, dynamic>> notes = [];
  Map<String, dynamic> identity = {};
  @override
  void initState() { super.initState(); load(); }

  Future<void> load() async {
    setState(() { busy = true; error = null; });
    try {
      final me = Map<String, dynamic>.from(await widget.api.request('GET', '/me') as Map);
      final observations = Map<String, dynamic>.from(await widget.api.request('GET', '/observaciones') as Map);
      if (mounted) setState(() {
        identity = Map<String, dynamic>.from(me['data'] as Map);
        notes = (observations['data'] as List).map((v) => Map<String, dynamic>.from(v as Map)).toList();
      });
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
    final open = notes.where((e) => e['estado'] == 'pendiente').length;
    final review = notes.where((e) => e['estado'] == 'en_revision').length;
    final resolved = notes.where((e) => e['estado'] == 'resuelta').length;
    return RefreshIndicator(onRefresh: load, child: ListView(padding: const EdgeInsets.all(14), children: [
      Card(child: ListTile(leading: const CircleAvatar(child: Icon(Icons.person)),
        title: Text('${identity['nombre'] ?? 'Administrador'}'),
        subtitle: Text('${identity['correo'] ?? ''}\nPerfil: ${identity['rol'] ?? 'Admin'}'),
        isThreeLine: true)),
      const SectionHeading('Resumen de observaciones'),
      Row(children: [
        Expanded(child: StatTile(title: 'Total', value: '${notes.length}', icon: Icons.description)),
        Expanded(child: StatTile(title: 'Pendientes', value: '$open', icon: Icons.schedule)),
      ]),
      Row(children: [
        Expanded(child: StatTile(title: 'En revisión', value: '$review', icon: Icons.rate_review)),
        Expanded(child: StatTile(title: 'Resueltas', value: '$resolved', icon: Icons.task_alt)),
      ]),
      const SectionHeading('Últimas observaciones'),
      if (notes.isEmpty) const Card(child: Padding(padding: EdgeInsets.all(20), child: Text('Aún no hay observaciones internas.'))),
      ...notes.take(5).map((item) => Card(child: ListTile(
        leading: const Icon(Icons.notes_rounded),
        title: Text('${item['titulo']}'),
        subtitle: Text('Estado: ${item['estado']}'),
      ))),
    ]));
  }
}
