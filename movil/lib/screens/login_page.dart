import 'package:flutter/material.dart';
import '../api.dart';
import '../main.dart';

class LoginPage extends StatefulWidget {
  const LoginPage({super.key, required this.onLoggedIn});
  final void Function(ElevenApi api, Map<String, dynamic> response) onLoggedIn;
  @override
  State<LoginPage> createState() => _LoginPageState();
}

class _LoginPageState extends State<LoginPage> {
  final _form = GlobalKey<FormState>();
  final _email = TextEditingController();
  final _password = TextEditingController();
  final _endpoint = TextEditingController(text: const String.fromEnvironment(
    'API_BASE_URL', defaultValue: 'http://10.0.2.2:8000/api/v1'));
  bool _passwordVisible = false;
  bool _busy = false;
  String? _error;

  @override
  void dispose() {
    _email.dispose(); _password.dispose(); _endpoint.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (!_form.currentState!.validate() || _busy) return;
    setState(() { _busy = true; _error = null; });
    final api = ElevenApi(_endpoint.text);
    try {
      final response = await api.login(_email.text, _password.text);
      if (!mounted) { api.close(); return; }
      widget.onLoggedIn(api, response);
    } catch (e) {
      api.close();
      if (mounted) setState(() => _error = e.toString());
    } finally {
      if (mounted) setState(() => _busy = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(body: SafeArea(child: Center(child: SingleChildScrollView(
      padding: const EdgeInsets.all(24),
      child: ConstrainedBox(constraints: const BoxConstraints(maxWidth: 430), child: Form(
        key: _form,
        child: Column(crossAxisAlignment: CrossAxisAlignment.stretch, children: [
          Container(width: 78, height: 78, alignment: Alignment.center,
            decoration: const BoxDecoration(color: wine, shape: BoxShape.circle),
            child: const Icon(Icons.inventory_2_rounded, size: 38, color: gold)),
          const SizedBox(height: 22),
          const Text('ELEVEN', textAlign: TextAlign.center,
            style: TextStyle(fontSize: 31, fontWeight: FontWeight.w900, color: wine, letterSpacing: 5)),
          const Text('PANEL MÓVIL · ADMINISTRACIÓN', textAlign: TextAlign.center,
            style: TextStyle(color: Colors.black54, letterSpacing: 1.2)),
          const SizedBox(height: 32),
          TextFormField(controller: _email, keyboardType: TextInputType.emailAddress,
            decoration: const InputDecoration(labelText: 'Correo del administrador', prefixIcon: Icon(Icons.mail_outline)),
            validator: (value) => value == null || !value.contains('@') ? 'Escribe tu correo.' : null),
          const SizedBox(height: 14),
          TextFormField(controller: _password, obscureText: !_passwordVisible,
            decoration: InputDecoration(labelText: 'Contraseña', prefixIcon: const Icon(Icons.lock_outline),
              suffixIcon: IconButton(
                tooltip: _passwordVisible ? 'Ocultar contraseña' : 'Mostrar contraseña',
                icon: Icon(_passwordVisible ? Icons.visibility_off : Icons.visibility),
                onPressed: () => setState(() => _passwordVisible = !_passwordVisible))),
            validator: (value) => value == null || value.isEmpty ? 'Escribe tu contraseña.' : null),
          const SizedBox(height: 15),
          ExpansionTile(title: const Text('Conexión con Laravel'), children: [
            Padding(padding: const EdgeInsets.all(8), child: TextFormField(
              controller: _endpoint,
              decoration: const InputDecoration(labelText: 'URL de la API', hintText: 'http://10.0.2.2:8000/api/v1'),
              validator: (value) {
                final uri = Uri.tryParse(value ?? '');
                return uri == null || !uri.hasScheme || uri.host.isEmpty
                    ? 'Indica una URL válida.' : null;
              },
            )),
            const Padding(padding: EdgeInsets.all(8), child: Text(
              '10.0.2.2 es tu PC desde el emulador Android. En un celular físico utiliza la IP local del PC.',
              style: TextStyle(fontSize: 12))),
          ]),
          if (_error != null) Padding(padding: const EdgeInsets.symmetric(vertical: 12), child: Text(_error!,
            style: const TextStyle(color: Colors.red), textAlign: TextAlign.center)),
          const SizedBox(height: 18),
          FilledButton.icon(onPressed: _busy ? null : _submit,
            icon: _busy ? const SizedBox(width: 18, height: 18,
              child: CircularProgressIndicator(strokeWidth: 2)) : const Icon(Icons.login),
            label: const Padding(padding: EdgeInsets.all(14), child: Text('Ingresar al panel'))),
          const SizedBox(height: 18),
          const Text('Acceso exclusivo para personal administrador. La aplicación administra observaciones internas; no procesa pedidos ni pagos.',
            textAlign: TextAlign.center, style: TextStyle(fontSize: 12, color: Colors.black54)),
        ]),
      )),
    ))));
  }
}
