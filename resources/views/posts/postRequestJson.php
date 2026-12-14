<html>
  <head>
    <meta charset="utf-8" />
    <title>Post Request</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
  </head>
  <body>
    <div class="container">
      <h1>List Post</h1>

      <?php if (isset($result['id'])) { ?>
        <table class="table table-striped">
          <tbody>
            <tr>
              <td>ID</td>
              <td><?= htmlspecialchars((string) $result['id']) ?></td>
            </tr>
            <tr>
              <td>User ID</td>
              <td><?= htmlspecialchars((string) $result['user_id']) ?></td>
            </tr>
            <tr>
              <td>Title</td>
              <td><?= htmlspecialchars((string) $result['title']) ?></td>
            </tr>
            <tr>
              <td>Content</td>
              <td><?= htmlspecialchars((string) $result['content']) ?></td>
            </tr>
            <tr>
              <td>Status</td>
              <td><?= htmlspecialchars((string) $result['status']) ?></td>
            </tr>
            <tr>
              <td>Created At</td>
              <td><?= htmlspecialchars((string) $result['created_at']) ?></td>
            </tr>
            <tr>
              <td>Updated At</td>
              <td><?= htmlspecialchars((string) $result['updated_at']) ?></td>
            </tr>
          </tbody>
        </table>
      <?php } else { ?>
        <div class="alert alert-danger">
          Gagal membuat post. Response dari Web Service:
          <pre><?= htmlspecialchars((string) json_encode($result, JSON_PRETTY_PRINT)) ?></pre>
        </div>
      <?php } ?>
    </div>
  </body>
</html>